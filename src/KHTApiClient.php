<?php

namespace KHT;

use Exception;
use Monolog\Logger;
use Monolog\Handler\StreamHandler;

class KHTApiClient
{
    private $baseUrl;
    private $clientId;
    private $clientSecret;
    private $token;
    private $tokenExpiry;
    private $hospitalId;
    private $logger;
    private $authRetry = false;
    /** @var array<string,string> */
    private $endpoints;

public function __construct($hospitalId = DEFAULT_HOSPITAL_ID)
{
    if (CLIENT_ID === '' || CLIENT_SECRET === '') {
        throw new Exception('API credentials are not configured.');
    }

    $this->baseUrl = BASE_URL;
    $this->clientId = CLIENT_ID;
    $this->clientSecret = CLIENT_SECRET;
    $this->hospitalId = (string)$hospitalId;
    $this->token = null;
    $this->tokenExpiry = 0;
    $this->endpoints = require __DIR__ . '/../config/api_endpoints.php';

    if (class_exists(Logger::class) && LOG_ENABLED) {
        $this->logger = new Logger('kht-api');
        $this->logger->pushHandler(new StreamHandler(LOG_FILE, Logger::INFO));
    }
}

    private function endpoint(string $key): string
    {
        if (empty($this->endpoints[$key])) {
            throw new Exception('Unknown API endpoint key: ' . $key);
        }
        return $this->endpoints[$key];
    }

    public function setHospitalId($hospitalId): void
    {
        $this->hospitalId = (string)$hospitalId;
    }

    private function tokenCacheFile(): string
    {
        return sys_get_temp_dir() . '/kht_token_cache_' . md5($this->clientId . '|' . $this->hospitalId) . '.json';
    }

    private function getToken(): string
    {
        if ($this->token && time() < $this->tokenExpiry) {
            return $this->token;
        }

        $cacheFile = $this->tokenCacheFile();
        if (is_file($cacheFile)) {
            $data = json_decode((string)file_get_contents($cacheFile), true);
            if (
                is_array($data)
                && !empty($data['token'])
                && !empty($data['expiry'])
                && time() < (int)$data['expiry']
            ) {
                $this->token = $data['token'];
                $this->tokenExpiry = (int)$data['expiry'];
                return $this->token;
            }
        }

        $url = $this->baseUrl . ltrim($this->endpoint('token'), '/');
        $payload = json_encode([
            'client_id' => $this->clientId,
            'client_secret' => $this->clientSecret,
            'grant_type' => 'client_credentials',
        ]);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST => true,
            CURLOPT_HTTPHEADER => ['Content-Type: application/json', 'Accept: application/json'],
            CURLOPT_POSTFIELDS => $payload,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_TIMEOUT => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        if ($error) {
            $this->log('error', 'Token cURL error: ' . $error);
            throw new Exception('Failed to connect to authentication service.');
        }

        if ($httpCode !== 200) {
            $this->log('error', "Token request failed (HTTP $httpCode)");
            throw new Exception('Failed to obtain access token.');
        }

        $data = json_decode((string)$response, true);
        if (!is_array($data) || empty($data['access_token'])) {
            $this->log('error', 'Token response missing access_token');
            throw new Exception('Invalid token response.');
        }

        $this->token = $data['access_token'];
        $this->tokenExpiry = time() + max(60, (int)($data['expires_in'] ?? 86399) - 60);

        @file_put_contents($cacheFile, json_encode([
            'token' => $this->token,
            'expiry' => $this->tokenExpiry,
        ]));

        return $this->token;
    }

    private function clearTokenCache(): void
    {
        $cacheFile = $this->tokenCacheFile();
        if (is_file($cacheFile)) {
            @unlink($cacheFile);
        }
        $this->token = null;
        $this->tokenExpiry = 0;
    }

    private function request(
        string $endpoint,
        string $method = 'GET',
        array $customHeaders = [],
        $body = null,
        bool $requireAuth = true
    ) {
        // All KHT APIs (including patient registration) use the same BASE_URL
        $url = $this->baseUrl . ltrim($endpoint, '/');

        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
            'hospitalid: ' . $this->hospitalId,
        ];

        if ($requireAuth) {
            $headers[] = 'Authorization: Bearer ' . $this->getToken();
        }

        foreach ($customHeaders as $header) {
            $parts = explode(':', $header, 2);
            if (count($parts) === 2) {
                $key = trim($parts[0]);
                $headers = array_values(array_filter($headers, function ($h) use ($key) {
                    return stripos($h, $key . ':') !== 0;
                }));
            }
            $headers[] = $header;
        }

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_TIMEOUT => 45,
            CURLOPT_HTTPHEADER => $headers,
        ]);

        $method = strtoupper($method);
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            if ($body !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, is_string($body) ? $body : json_encode($body));
            }
        } elseif ($method !== 'GET') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, $method);
            if ($body !== null) {
                curl_setopt($ch, CURLOPT_POSTFIELDS, is_string($body) ? $body : json_encode($body));
            }
        } elseif ($body !== null) {
            // Some Alok endpoints accept GET with body
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'GET');
            curl_setopt($ch, CURLOPT_POSTFIELDS, is_string($body) ? $body : json_encode($body));
        }

        $response = curl_exec($ch);
        $httpCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        $error = curl_error($ch);
        curl_close($ch);

        // Temporary registration debug (server logs only — never sent to browser)
        if (stripos($endpoint, 'PatientRegistration') !== false || stripos($endpoint, 'AlokApi') !== false) {
            $safeHeaders = array_values(array_filter($headers, function ($h) {
                return stripos($h, 'Authorization:') !== 0 && stripos($h, 'client_secret') === false;
            }));
            $payloadLog = $body === null ? null : (is_string($body) ? $body : json_encode($body));
            $rawSnip = substr(preg_replace('/\s+/', ' ', (string)$response), 0, 800);
            $this->log(
                'info',
                'REG_DEBUG url=' . $url
                . ' method=' . $method
                . ' headers=' . json_encode($safeHeaders)
                . ' payload=' . Security::maskSensitive((string)$payloadLog)
                . ' http=' . $httpCode
                . ' curl_error=' . ($error !== '' ? $error : 'none')
                . ' raw=' . Security::maskSensitive($rawSnip)
            );
        }

        if ($error) {
            $this->log('error', "cURL error for $endpoint: $error");
            throw new Exception('API request failed. Please try again.');
        }

        if ($httpCode === 401 && $requireAuth && !$this->authRetry) {
            $this->authRetry = true;
            $this->clearTokenCache();
            $result = $this->request($endpoint, $method, $customHeaders, $body, $requireAuth);
            $this->authRetry = false;
            return $result;
        }

        if ($httpCode >= 500) {
            $this->log('error', "Server error from $endpoint (HTTP $httpCode) URL=$url");
            throw new Exception('Hospital service is temporarily unavailable.');
        }

        if ($httpCode === 404) {
            $this->log('error', "Not found from $endpoint (HTTP 404) URL=$url");
            throw new Exception(
                'Hospital API endpoint was not found (HTTP 404): ' . $endpoint
            );
        }

        $decoded = json_decode((string)$response, true);
        if ($decoded === null && $response !== '' && $response !== 'null') {
            $snip = substr(preg_replace('/\s+/', ' ', (string)$response), 0, 300);
            $this->log('error', "Invalid JSON from $endpoint (HTTP $httpCode) URL=$url BODY=$snip");
            if ($httpCode >= 400) {
                throw new Exception(
                    "Hospital API returned HTTP $httpCode (non-JSON). Check endpoint path and method for: $endpoint"
                );
            }
            throw new Exception('Invalid API response format.');
        }

        if ($httpCode >= 400) {
            $msg = is_array($decoded)
                ? (string)($decoded['Message'] ?? $decoded['message'] ?? $decoded['error'] ?? '')
                : '';
            $this->log('error', "HTTP $httpCode from $endpoint URL=$url MSG=" . ($msg !== '' ? $msg : substr((string)$response, 0, 200)));
            throw new Exception(
                $msg !== ''
                    ? $msg
                    : "Hospital API request failed (HTTP $httpCode)."
            );
        }

        $this->log('info', "Request to $endpoint returned HTTP $httpCode");
        return $decoded;
    }

    public function getDoctorDetails($hospitalId = null)
    {
        $headers = [];
        if ($hospitalId !== null) {
            $headers[] = 'hospitalid: ' . $hospitalId;
        }
        return $this->request($this->endpoint('doctorDetails'), 'GET', $headers);
    }

    public function generateOTP($phoneNum, $date, $patientName, $hospitalId = null)
    {
        $headers = [
            'PhoneNum: ' . $phoneNum,
            'date: ' . $date,
            'PatientName: ' . $patientName,
        ];
        if ($hospitalId !== null) {
            $headers[] = 'hospitalid: ' . $hospitalId;
        }
        return $this->request($this->endpoint('generateOtp'), 'GET', $headers);
    }

    public function getDoctorAppointments($doctorId, $date, $hospitalId = null)
    {
        // Postman / backend expect header name "date" (dd-MM-yyyy)
        $headers = [
            'Doc_Id: ' . $doctorId,
            'date: ' . $date,
        ];
        if ($hospitalId !== null) {
            $headers[] = 'hospitalid: ' . $hospitalId;
        }
        return $this->request($this->endpoint('appointments'), 'GET', $headers);
    }

    public function getDoctorProfile($doctorId, $hospitalId = null)
    {
        $headers = ['DoctorId: ' . $doctorId];
        if ($hospitalId !== null) {
            $headers[] = 'hospitalid: ' . $hospitalId;
        }
        return $this->request($this->endpoint('doctorProfile'), 'GET', $headers);
    }

    public function getSpecialisationForDoctor($specialisationId, $hospitalId = null)
    {
        $headers = ['SpecialisationId: ' . $specialisationId];
        if ($hospitalId !== null) {
            $headers[] = 'hospitalid: ' . $hospitalId;
        }
        return $this->request($this->endpoint('doctorsBySpecialisation'), 'GET', $headers);
    }

    public function getSalutation()
    {
        return $this->request($this->endpoint('salutations'), 'GET');
    }

    public function getRegisteredPatientDetails($uhid, $contactNo, $hospitalId = null)
    {
        $headers = [
            'Uhid: ' . $uhid,
            'ContactNo: ' . $contactNo,
        ];
        if ($hospitalId !== null) {
            $headers[] = 'hospitalid: ' . $hospitalId;
        }
        return $this->request($this->endpoint('registeredPatient'), 'GET', $headers);
    }

    public function getDocAppointAvailableDays($fromDate, $toDate, $consultantId, $splitTime = '10', $hospitalId = null)
    {
        $hid = $hospitalId !== null ? (string)$hospitalId : $this->hospitalId;
        $headers = [
            'FromDate: ' . $fromDate,
            'ToDate: ' . $toDate,
            'ConsultantId: ' . $consultantId,
            'SplitTime: ' . $splitTime,
            'hospitalid: ' . $hid,
        ];
        return $this->request($this->endpoint('availableDays'), 'GET', $headers);
    }

    public function getSpecialisation()
    {
        return $this->request($this->endpoint('specialisations'), 'GET');
    }
public function saveAppointment(array $appointmentData)
{
    $required = [
        'hospitalid', 'Doc_id', 'title_id', 'first_name', 'last_name',
        'gender', 'dob', 'age', 'appointment_date', 'from_time', 'to_time', 'phoneno', 'OTP', 'Uhid',
    ];
    foreach ($required as $field) {
        if (!array_key_exists($field, $appointmentData) || $appointmentData[$field] === '') {
            throw new Exception("Missing required field: $field");
        }
    }
    if (!isset($appointmentData['description'])) {
        $appointmentData['description'] = '';
    }
    if (!isset($appointmentData['middle_name'])) {
        $appointmentData['middle_name'] = '';
    }
    return $this->request($this->endpoint('saveAppointment'), 'POST', [], $appointmentData);
}

public function patientRegistration(array $patientData)
    {
        $required = [
            'Salutation', 'FName', 'Gender', 'DOB', 'Address1', 'District',
            'State', 'Country', 'PinCode', 'MobileNo', 'Hospital_id',
        ];
        foreach ($required as $field) {
            if (!isset($patientData[$field]) || $patientData[$field] === '') {
                throw new Exception("Missing required patient field: $field");
            }
        }

        $defaults = [
            'Code' => '',
            'MName' => '',
            'LName' => '',
            'Age' => Security::calculateAge($patientData['DOB']),
            'PatientCategory_ID' => '',
            'OrgId' => '',
            'Nextofkin' => '',
            'Address2' => '',
            'Area' => '',
            'Fax_number' => '',
            'EmailId' => '',
            'Staff_Number' => '',
            'Reg_Date' => '',
            'Validate_Date' => '',
            'Relation_ID' => '',
            'Religion_ID' => '',
            'Education' => '',
            'Occupation' => '',
            'Monthly_Income' => '',
            'Attendent' => '',
            'Attend_Relationship' => '',
            'MaritalStatus' => '',
            'Createdby' => '',
            'Updatedby' => '',
            'Createddate' => '',
            'Updateddate' => '',
            'BloodGroup' => '',
            'RefId' => '1',
            'Consultantid' => '6',
            'Provision' => '',
            'Mother_UHID' => '',
            'Passportno' => '',
            'PassportDetails' => '',
            'VisaNo' => '',
            'VisaExpiry' => '',
            'PassportExpiry' => '',
            'International' => '',
            'Baby' => '',
            'Emergency' => '',
            'ReferralSource' => '',
            'SpouseNumber' => '',
        ];

        $patientData = array_merge($defaults, $patientData);

        // Same BASE_URL as all other KHT APIs; path from config/api_endpoints.php
        // This endpoint requires POST (GET is rejected with HTTP 400).
        return $this->request(
            $this->endpoint('patientRegistration'),
            'POST',
            [],
            $patientData,
            KHT_PATIENT_REG_AUTH
        );
    }

    private function log(string $level, string $message): void
    {
        $message = Security::maskSensitive($message);
        if ($this->logger) {
            $this->logger->$level($message);
        } elseif (LOG_ENABLED) {
            file_put_contents(
                LOG_FILE,
                date('Y-m-d H:i:s') . " [$level] $message\n",
                FILE_APPEND
            );
        }
    }
}
