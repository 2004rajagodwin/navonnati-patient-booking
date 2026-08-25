<?php

require_once __DIR__ . '/../vendor/autoload.php';
require_once __DIR__ . '/../config/config.php';

use KHT\KHTApiClient;
use KHT\Security;

Security::sendSecurityHeaders();
Security::applyCors();
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

$action = $_GET['action'] ?? '';
$response = ['success' => false, 'message' => 'Invalid action', 'data' => null];

$mutatingActions = ['generateOTP', 'patientRegistration', 'saveAppointment', 'lookupPatientByMobile'];
$csrfRequired = in_array($action, $mutatingActions, true)
    || $_SERVER['REQUEST_METHOD'] === 'POST';

/**
 * Safely read Status/status from inconsistent KHT responses.
 */
if (!function_exists('apiStatus')) {
    function apiStatus(?array $result): array
    {
        if (!is_array($result)) {
            return ['code' => '', 'message' => ''];
        }
        $status = $result['Status'] ?? $result['status'] ?? null;
        if (is_array($status)) {
            return [
                'code' => (string)($status['code'] ?? ''),
                'message' => (string)($status['message'] ?? ''),
            ];
        }
        return [
            'code' => (string)($result['Code'] ?? ''),
            'message' => (string)($result['Message'] ?? ''),
        ];
    }
}

if (!function_exists('apiDataRows')) {
    function apiDataRows(?array $result): array
    {
        $data = $result['Data'] ?? null;
        return is_array($data) ? $data : [];
    }
}

/**
 * Remember mobile -> patient(s). Supports multiple patients per mobile for dropdown.
 * UHID is stored internally only — never shown as a booking UI field.
 */
function rememberPatientMobile(string $mobile, string $uhid, array $patient = []): void
{
    if ($mobile === '' || $uhid === '') {
        return;
    }
    if (!isset($_SESSION['patients_by_mobile']) || !is_array($_SESSION['patients_by_mobile'])) {
        $_SESSION['patients_by_mobile'] = [];
    }
    if (!isset($_SESSION['patients_by_mobile'][$mobile]) || !is_array($_SESSION['patients_by_mobile'][$mobile])) {
        $_SESSION['patients_by_mobile'][$mobile] = [];
    }

    $entry = array_merge($patient, [
        'uhid' => $uhid,
        'mobile' => $mobile,
    ]);
    if (empty($entry['fullName'])) {
        $entry['fullName'] = trim(($entry['firstName'] ?? '') . ' ' . ($entry['middleName'] ?? '') . ' ' . ($entry['lastName'] ?? ''));
    }

    $list = &$_SESSION['patients_by_mobile'][$mobile];
    $found = false;
    foreach ($list as $i => $row) {
        if (!is_array($row)) {
            continue;
        }
        if ((string)($row['uhid'] ?? '') === $uhid) {
            $list[$i] = array_merge($row, $entry);
            $found = true;
            break;
        }
    }
    if (!$found) {
        $list[] = $entry;
    }

    // Backward-compatible single pointer (latest)
    if (!isset($_SESSION['patient_by_mobile']) || !is_array($_SESSION['patient_by_mobile'])) {
        $_SESSION['patient_by_mobile'] = [];
    }
    $_SESSION['patient_by_mobile'][$mobile] = $entry;
}

function findPatientsByMobile(string $mobile): array
{
    $list = $_SESSION['patients_by_mobile'][$mobile] ?? null;
    if (is_array($list) && $list) {
        return array_values(array_filter($list, 'is_array'));
    }
    $single = $_SESSION['patient_by_mobile'][$mobile] ?? null;
    return is_array($single) ? [$single] : [];
}

function findPatientByMobile(string $mobile): ?array
{
    $list = findPatientsByMobile($mobile);
    return $list[0] ?? null;
}

function normalizePatientRow(array $p, string $fallbackUhid = '', string $fallbackMobile = ''): array
{
    $patient = [
        'title' => $p['Title'] ?? ($p['title'] ?? 'Mr.'),
        'titleId' => Security::mapTitleToId($p['Title'] ?? ($p['titleId'] ?? $p['title'] ?? '1')),
        'firstName' => trim($p['FirstName'] ?? ($p['firstName'] ?? '')),
        'middleName' => trim($p['MiddleName'] ?? ($p['middleName'] ?? '')),
        'lastName' => trim($p['LastName'] ?? ($p['lastName'] ?? '')),
        'gender' => Security::mapGenderToCode($p['Gender'] ?? ($p['gender'] ?? 'M')),
        'dob' => $p['DOB'] ?? ($p['dob'] ?? ''),
        'age' => $p['Age'] ?? ($p['age'] ?? ''),
        'email' => $p['Email'] ?? ($p['email'] ?? ''),
        'mobile' => $p['ContactNo'] ?? ($p['mobile'] ?? $fallbackMobile),
        'uhid' => $p['Uhid'] ?? ($p['uhid'] ?? $fallbackUhid),
    ];
    if ($patient['age'] === '' && $patient['dob'] !== '') {
        $patient['age'] = Security::calculateAge($patient['dob']);
    }
    $patient['fullName'] = trim($patient['firstName'] . ' ' . $patient['middleName'] . ' ' . $patient['lastName']);
    return $patient;
}

try {
    if (!Security::checkRateLimit($action ?: 'unknown', RATE_LIMIT_MAX, RATE_LIMIT_WINDOW)) {
        http_response_code(429);
        throw new Exception('Too many requests. Please wait and try again.');
    }

    if ($csrfRequired) {
        $csrf = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_GET['csrf'] ?? '');
        if (!Security::validateCsrf($csrf)) {
            http_response_code(403);
            throw new Exception('Invalid security token. Refresh the page and try again.');
        }
    }

    if (CLIENT_ID === '' || CLIENT_SECRET === '') {
        throw new Exception('Server is not configured with API credentials.');
    }

    $hospitalId = preg_replace('/\D+/', '', $_GET['hospitalid'] ?? DEFAULT_HOSPITAL_ID) ?: DEFAULT_HOSPITAL_ID;
    $client = new KHTApiClient($hospitalId);

    switch ($action) {
        case 'csrf':
            $response = ['success' => true, 'data' => ['csrf' => Security::csrfToken()]];
            break;

        case 'getSpecialisation':
            $result = $client->getSpecialisation();
            $status = apiStatus($result);
            $byName = [];
            foreach (apiDataRows($result) as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $id = (string)($row['ID'] ?? '');
                $name = trim(preg_replace('/\s+/', ' ', (string)($row['Name'] ?? '')));
                if ($id === '' || $name === '') {
                    continue;
                }
                // Skip junk / placeholder names
                if (preg_match('/^(A|AA|AAA|TEST)$/i', $name)) {
                    continue;
                }
                $key = strtoupper($name);
                // Keep first ID per unique specialisation name
                if (!isset($byName[$key])) {
                    $byName[$key] = [
                        'id' => $id,
                        'code' => trim((string)($row['Code'] ?? '')),
                        'name' => $name,
                    ];
                }
            }
            $list = array_values($byName);
            usort($list, function ($a, $b) {
                return strcasecmp($a['name'], $b['name']);
            });
            $response = [
                'success' => true,
                'message' => $status['message'],
                'data' => ['items' => $list],
            ];
            break;

        case 'getDoctorsBySpecialisation':
            $specId = preg_replace('/\D+/', '', $_GET['specialisationId'] ?? '');
            if ($specId === '') {
                throw new Exception('Specialisation is required');
            }
            $result = $client->getSpecialisationForDoctor($specId);
            $status = apiStatus($result);
            $byId = [];
            foreach (apiDataRows($result) as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $id = (string)($row['ID'] ?? '');
                $name = trim(preg_replace('/\s+/', ' ', (string)($row['Name'] ?? '')));
                if ($id === '' || $name === '') {
                    continue;
                }
                if (preg_match('/^Dr\.?\s*SELF$/i', $name)) {
                    continue;
                }
                if (!isset($byId[$id])) {
                    $byId[$id] = [
                        'id' => $id,
                        'code' => trim((string)($row['Code'] ?? '')),
                        'name' => $name,
                        'designation' => trim((string)($row['Designation'] ?? '')),
                        'consultantType' => trim((string)($row['ConsultantType'] ?? '')),
                    ];
                }
            }
            $list = array_values($byId);
            usort($list, function ($a, $b) {
                return strcasecmp($a['name'], $b['name']);
            });
            $response = [
                'success' => true,
                'message' => $status['message'],
                'data' => ['doctors' => $list],
            ];
            break;

        case 'getDoctorProfile':
            $doctorId = preg_replace('/\D+/', '', $_GET['doctorId'] ?? '');
            if ($doctorId === '') {
                throw new Exception('Doctor is required');
            }
            $result = $client->getDoctorProfile($doctorId);
            $status = apiStatus($result);
            $profile = null;
            $rows = apiDataRows($result);
            if (!empty($rows[0]) && is_array($rows[0])) {
                $d = $rows[0];
                $profile = [
                    'id' => (string)($d['ID'] ?? $doctorId),
                    'code' => trim($d['Code'] ?? ''),
                    'name' => trim($d['Name'] ?? ''),
                    'gender' => trim($d['Gender'] ?? ''),
                    'mobile' => trim($d['MobileNumber'] ?? ''),
                    'email' => trim($d['Email'] ?? ''),
                    'qualification' => trim($d['Qualification'] ?? ''),
                    'designation' => trim($d['Designation'] ?? ''),
                    'consultantType' => trim($d['ConsultantType'] ?? ''),
                    'specialisation' => trim($d['Specialisation'] ?? ''),
                    'deptName' => trim($d['DeptName'] ?? ''),
                ];
            }
            $response = [
                'success' => $profile !== null,
                'message' => $profile ? 'Doctor profile loaded' : ($status['message'] ?: 'Doctor profile not found'),
                'data' => $profile,
            ];
            break;

        case 'getAvailableDays':
            $doctorId = preg_replace('/\D+/', '', $_GET['doctorId'] ?? '');
            $from = trim($_GET['fromDate'] ?? '');
            $to = trim($_GET['toDate'] ?? '');
            $split = preg_replace('/\D+/', '', $_GET['splitTime'] ?? '10') ?: '10';
            if ($doctorId === '') {
                throw new Exception('Doctor is required');
            }
            if ($from === '') {
                $from = date('d-m-Y');
            }
            if ($to === '') {
                $to = date('d-m-Y', strtotime('+30 days'));
            }
            if (Security::isValidDateYmd($from)) {
                $from = Security::ymdToDmy($from);
            }
            if (Security::isValidDateYmd($to)) {
                $to = Security::ymdToDmy($to);
            }
            if (!Security::isValidDateDmy($from) || !Security::isValidDateDmy($to)) {
                throw new Exception('Invalid date range');
            }

            $result = $client->getDocAppointAvailableDays($from, $to, $doctorId, $split);
            $status = apiStatus($result);
            $days = [];
            foreach (apiDataRows($result) as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $appt = $row['ApptDate'] ?? '';
                // Normalize to Y-m-d for <input type="date">
                $ymd = $appt;
                if (preg_match('/^\d{2}-\d{2}-\d{4}$/', $appt)) {
                    $ymd = Security::dmyToYmd($appt);
                } elseif (preg_match('/^\d{4}-\d{2}-\d{2}/', $appt)) {
                    $ymd = substr($appt, 0, 10);
                }
                if ($ymd === '') {
                    continue;
                }
                $aptStatus = strtoupper(trim((string)($row['AptStatus'] ?? '')));
                $days[] = [
                    'date' => $ymd,
                    'status' => $aptStatus,
                    'available' => $aptStatus === 'Y',
                ];
            }
            $response = [
                'success' => true,
                'message' => $status['message'] ?: (count($days) ? 'Available days loaded' : 'No date available'),
                'data' => [
                    'days' => $days,
                    'from' => $from,
                    'to' => $to,
                ],
            ];
            break;

        case 'getAppointments':
            $docId = preg_replace('/\D+/', '', $_GET['docId'] ?? '');
            $date = trim($_GET['date'] ?? '');
            if ($docId === '' || $date === '') {
                throw new Exception('Missing doctor or date');
            }
            if (Security::isValidDateYmd($date)) {
                $date = Security::ymdToDmy($date);
            }
            if (!Security::isValidDateDmy($date)) {
                throw new Exception('Invalid date format');
            }
            $result = $client->getDoctorAppointments($docId, $date);
            $status = apiStatus($result);
            $slots = [];
            foreach (apiDataRows($result) as $slot) {
                if (!is_array($slot)) {
                    continue;
                }
                $slotStatus = (string)($slot['SlotStatus'] ?? 'Unavailable');
                $slots[] = [
                    'appointmentDate' => $slot['AppointmentDate'] ?? '',
                    'from' => $slot['FromTime'] ?? '',
                    'to' => $slot['ToTime'] ?? '',
                    'status' => $slotStatus,
                    'available' => strcasecmp($slotStatus, 'Available') === 0,
                ];
            }
            $response = [
                'success' => true,
                'message' => $status['message'],
                'data' => [
                    'slots' => $slots,
                ],
            ];
            break;

        case 'getSalutation':
            $result = $client->getSalutation();
            $status = apiStatus($result);
            $list = [];
            foreach (apiDataRows($result) as $row) {
                if (!is_array($row)) {
                    continue;
                }
                $list[] = [
                    'id' => (string)($row['ID'] ?? ''),
                    'name' => trim($row['Name'] ?? ''),
                ];
            }
            $response = [
                'success' => true,
                'message' => $status['message'],
                'data' => ['items' => $list],
            ];
            break;

        // Mobile-only login: resolve patients from session + optional known UHIDs (from client cache).
        // Never requires the user to type UHID in the UI.
        case 'lookupPatientByMobile':
            $mobile = Security::sanitizeMobile($_GET['contact'] ?? ($_GET['mobile'] ?? ''));
            if (!Security::isValidMobile($mobile)) {
                throw new Exception('Enter a valid 10-digit mobile number');
            }

            $knownUhids = [];
            $rawUhids = trim($_GET['uhids'] ?? '');
            if ($rawUhids !== '') {
                foreach (explode(',', $rawUhids) as $u) {
                    $u = trim($u);
                    if ($u !== '') {
                        $knownUhids[$u] = true;
                    }
                }
            }
            foreach (findPatientsByMobile($mobile) as $cachedRow) {
                $u = trim((string)($cachedRow['uhid'] ?? ''));
                if ($u !== '') {
                    $knownUhids[$u] = true;
                }
            }

            $patients = [];
            $byUhid = [];

            foreach (array_keys($knownUhids) as $uhid) {
                try {
                    $result = $client->getRegisteredPatientDetails($uhid, $mobile);
                } catch (Exception $e) {
                    continue;
                }
                if (isset($result['Code']) && (string)$result['Code'] === '400') {
                    continue;
                }
                if (!empty($result['Data'][0]) && is_array($result['Data'][0])) {
                    $patient = normalizePatientRow($result['Data'][0], $uhid, $mobile);
                } else {
                    // Fall back to session cache for this UHID
                    $fallback = null;
                    foreach (findPatientsByMobile($mobile) as $row) {
                        if ((string)($row['uhid'] ?? '') === $uhid) {
                            $fallback = $row;
                            break;
                        }
                    }
                    if (!$fallback) {
                        continue;
                    }
                    $patient = normalizePatientRow($fallback, $uhid, $mobile);
                }
                if ($patient['uhid'] === '' || $patient['fullName'] === '') {
                    continue;
                }
                $byUhid[$patient['uhid']] = $patient;
                rememberPatientMobile($mobile, $patient['uhid'], $patient);
            }

            // Include any remaining session-only patients not refreshed above
            foreach (findPatientsByMobile($mobile) as $row) {
                $u = (string)($row['uhid'] ?? '');
                if ($u === '' || isset($byUhid[$u])) {
                    continue;
                }
                $patient = normalizePatientRow($row, $u, $mobile);
                if ($patient['fullName'] === '') {
                    continue;
                }
                $byUhid[$u] = $patient;
            }

            $patients = array_values($byUhid);
            usort($patients, function ($a, $b) {
                return strcasecmp($a['fullName'] ?? '', $b['fullName'] ?? '');
            });

            if (!$patients) {
                $response = [
                    'success' => false,
                    'message' => 'No registered patient found for this mobile. Please register as a new patient.',
                    'data' => ['needsRegistration' => true, 'mobile' => $mobile, 'patients' => []],
                ];
                break;
            }

            $response = [
                'success' => true,
                'message' => count($patients) === 1 ? 'Patient found' : 'Patients found',
                'data' => [
                    'mobile' => $mobile,
                    'patients' => $patients,
                    // Convenience: first/only patient
                    'patient' => $patients[0],
                ],
            ];
            break;

        case 'getPatientDetails':
            // Kept for internal/admin use — still requires UHID at API level
            $uhid = trim($_GET['uhid'] ?? '');
            $contact = Security::sanitizeMobile($_GET['contact'] ?? '');
            if ($uhid === '' || $contact === '') {
                throw new Exception('UHID and mobile number are required by hospital API');
            }
            if (!Security::isValidMobile($contact)) {
                throw new Exception('Enter a valid 10-digit mobile number');
            }
            $result = $client->getRegisteredPatientDetails($uhid, $contact);
            if (isset($result['Code']) && (string)$result['Code'] === '400') {
                $response = [
                    'success' => false,
                    'message' => $result['Message'] ?? 'Patient not found',
                    'data' => null,
                ];
                break;
            }
            $patient = null;
            if (!empty($result['Data'][0])) {
                $patient = normalizePatientRow($result['Data'][0], $uhid, $contact);
                rememberPatientMobile($contact, $patient['uhid'], $patient);
            }
            $response = [
                'success' => $patient !== null,
                'message' => $patient ? 'Patient found' : ($result['Status']['message'] ?? 'Patient not found'),
                'data' => $patient,
            ];
            break;

        case 'generateOTP':
            $phone = Security::sanitizeMobile($_GET['phone'] ?? '');
            $date = trim($_GET['date'] ?? '');
            $name = trim($_GET['patientName'] ?? '');
            if (!Security::isValidMobile($phone)) {
                throw new Exception('Enter a valid 10-digit mobile number');
            }
            if ($name === '') {
                throw new Exception('Patient name is required');
            }
            if (Security::isValidDateYmd($date)) {
                $date = Security::ymdToDmy($date);
            }
            if (!Security::isValidDateDmy($date)) {
                throw new Exception('Invalid appointment date');
            }
            $result = $client->generateOTP($phone, $date, $name);
            $status = apiStatus($result);
            $statusMsg = $status['message'];
            $rows = apiDataRows($result);
            $hasOtp = !empty($rows[0]['OTP']);
            $ok = $hasOtp
                && stripos($statusMsg, 'Invalid') === false
                && stripos($statusMsg, 'Unable') === false;

            // Never expose OTP to the browser
            $response = [
                'success' => $ok,
                'message' => $ok ? 'OTP sent to your mobile number' : ($statusMsg ?: 'Unable to generate OTP'),
                'data' => ['sent' => $ok, 'phone' => $phone],
            ];
            break;

        case 'patientRegistration':
            $input = json_decode((string)file_get_contents('php://input'), true);
            if (!is_array($input)) {
                throw new Exception('Invalid request body');
            }

            $mobile = Security::sanitizeMobile($input['MobileNo'] ?? '');
            if (!Security::isValidMobile($mobile)) {
                throw new Exception('Enter a valid 10-digit mobile number');
            }

            $fname = trim($input['FName'] ?? '');
            if ($fname === '' || !preg_match('/^[A-Za-z .]{2,50}$/', $fname)) {
                throw new Exception('Enter a valid first name');
            }

            $dobRaw = trim($input['DOB'] ?? '');
            $dob = Security::normalizeDobForRegistration($dobRaw);

            $payload = [
                'Salutation' => (string)(int)($input['Salutation'] ?? 1),
                'FName' => $fname,
                'MName' => trim($input['MName'] ?? ''),
                'LName' => trim($input['LName'] ?? ''),
                'Gender' => Security::mapGenderToCode($input['Gender'] ?? 'M'),
                'DOB' => $dob,
                'Age' => Security::calculateAge($dob),
                'Address1' => trim($input['Address1'] ?? 'N/A') ?: 'N/A',
                'Address2' => trim($input['Address2'] ?? ''),
                'District' => (string)($input['District'] ?? '1'),
                'State' => (string)($input['State'] ?? '1'),
                'Country' => (string)($input['Country'] ?? '1'),
                'PinCode' => preg_replace('/\D+/', '', $input['PinCode'] ?? '000000') ?: '000000',
                'MobileNo' => $mobile,
                'EmailId' => filter_var($input['EmailId'] ?? '', FILTER_VALIDATE_EMAIL) ?: '',
                'Hospital_id' => $hospitalId,
                'RefId' => (string)($input['RefId'] ?? '1'),
                'Consultantid' => (string)($input['Consultantid'] ?? '6'),
            ];

            $result = $client->patientRegistration($payload);
            $uhid = null;
            $dataRows = $result['Data'] ?? null;
            if (is_array($dataRows)) {
                if (isset($dataRows[0]) && is_array($dataRows[0])) {
                    $row = $dataRows[0];
                    $uhid = $row['UHID'] ?? $row['Uhid'] ?? $row['PatientUHID'] ?? $row['uhid'] ?? null;
                } elseif (is_string($dataRows) && preg_match('/[A-Z0-9]+\/\d+/i', $dataRows, $m)) {
                    $uhid = $m[0];
                }
            } elseif (is_string($dataRows) && preg_match('/[A-Z0-9]+\/\d+/i', $dataRows, $m)) {
                $uhid = $m[0];
            }

            $statusCode = (string)($result['Status']['code'] ?? $result['status']['code'] ?? $result['Code'] ?? '');
            $statusMsg = $result['Status']['message'] ?? $result['status']['message'] ?? $result['Message'] ?? '';
            $ok = $uhid !== null || $statusCode === '200' || stripos((string)$statusMsg, 'success') !== false;

            $patient = [
                'uhid' => $uhid,
                'mobile' => $mobile,
                'firstName' => $fname,
                'middleName' => $payload['MName'],
                'lastName' => $payload['LName'],
                'gender' => $payload['Gender'],
                'dob' => Security::normalizeDobForAppointment($dob),
                'age' => $payload['Age'],
                'titleId' => $payload['Salutation'],
                'fullName' => trim($fname . ' ' . $payload['LName']),
            ];

            if ($uhid) {
                rememberPatientMobile($mobile, $uhid, $patient);
            }

            $response = [
                'success' => (bool)$ok && $uhid !== null,
                'message' => ($ok && $uhid)
                    ? 'Registration successful'
                    : ($statusMsg ?: 'Registration failed. UHID not returned.'),
                'data' => $patient,
            ];
            break;

        case 'saveAppointment':
            $input = json_decode((string)file_get_contents('php://input'), true);
            if (!is_array($input)) {
                throw new Exception('Invalid request body');
            }

            $otp = preg_replace('/\D+/', '', $input['OTP'] ?? '');
            $mobile = Security::sanitizeMobile($input['phoneno'] ?? '');
            $uhid = trim($input['Uhid'] ?? '');
            $docId = preg_replace('/\D+/', '', $input['Doc_id'] ?? '');
            $apptDate = trim($input['appointment_date'] ?? '');
            $fromTime = trim($input['from_time'] ?? '');
            $toTime = trim($input['to_time'] ?? '');

            if (strlen($otp) < 4) {
                throw new Exception('Enter a valid OTP');
            }
            if (!Security::isValidMobile($mobile)) {
                throw new Exception('Invalid mobile number');
            }
            if ($uhid === '' || $docId === '') {
                throw new Exception('Patient and doctor details are required');
            }

            if (Security::isValidDateYmd($apptDate)) {
                $apptDateDmy = Security::ymdToDmy($apptDate);
            } elseif (Security::isValidDateDmy($apptDate)) {
                $apptDateDmy = $apptDate;
            } else {
                throw new Exception('Invalid appointment date');
            }

            if (!preg_match('/\d{1,2}:\d{2}\s?(AM|PM)/i', $fromTime) || !preg_match('/\d{1,2}:\d{2}\s?(AM|PM)/i', $toTime)) {
                throw new Exception('Invalid time slot');
            }
            if (!preg_match('/\d{2}-\d{2}-\d{4}/', $fromTime)) {
                $fromTime = $apptDateDmy . ' ' . $fromTime;
            }
            if (!preg_match('/\d{2}-\d{2}-\d{4}/', $toTime)) {
                $toTime = $apptDateDmy . ' ' . $toTime;
            }

            // Re-check slot availability before final booking
            $slotsResult = $client->getDoctorAppointments($docId, $apptDateDmy);
            $stillAvailable = false;
            $wantFrom = trim(preg_replace('/^\d{2}-\d{2}-\d{4}\s+/', '', $fromTime));
            $wantTo = trim(preg_replace('/^\d{2}-\d{2}-\d{4}\s+/', '', $toTime));
            foreach (($slotsResult['Data'] ?? []) as $slot) {
                if (
                    strcasecmp(trim($slot['FromTime'] ?? ''), $wantFrom) === 0
                    && strcasecmp(trim($slot['ToTime'] ?? ''), $wantTo) === 0
                    && strcasecmp($slot['SlotStatus'] ?? '', 'Available') === 0
                ) {
                    $stillAvailable = true;
                    break;
                }
            }
            if (!$stillAvailable) {
                throw new Exception('Selected time slot is no longer available. Please choose another slot.');
            }

            $dob = Security::normalizeDobForAppointment(trim($input['dob'] ?? '01-01-2000'));
            $appointmentData = [
                'hospitalid' => $hospitalId,
                'Doc_id' => $docId,
                'title_id' => Security::mapTitleToId($input['title_id'] ?? '1'),
                'first_name' => trim($input['first_name'] ?? '') ?: 'Patient',
                'middle_name' => trim($input['middle_name'] ?? ''),
                'last_name' => trim($input['last_name'] ?? ''),
                'gender' => Security::mapGenderToCode($input['gender'] ?? 'M'),
                'dob' => $dob,
                'age' => trim($input['age'] ?? '') ?: Security::calculateAge($dob),
                'appointment_date' => $apptDateDmy,
                'from_time' => $fromTime,
                'to_time' => $toTime,
                'description' => substr(trim($input['description'] ?? ''), 0, 250),
                'phoneno' => $mobile,
                'OTP' => $otp,
                'Uhid' => $uhid,
            ];

            $result = $client->saveAppointment($appointmentData);
            $status = apiStatus($result);
            $code = $status['code'];
            $message = $status['message'] ?: 'Booking failed';
            $ok = $code === '200';

            if ($ok) {
                rememberPatientMobile($mobile, $uhid);
            }

            $response = [
                'success' => $ok,
                'message' => $ok ? 'Appointment booked successfully' : $message,
                'data' => [
                    'message' => is_string($result['Data'] ?? null) ? $result['Data'] : ($result['Data'] ?? null),
                    'code' => $code,
                ],
            ];
            break;

        default:
            http_response_code(400);
            throw new Exception('Unknown action');
    }
} catch (Exception $e) {
    if (http_response_code() < 400) {
        http_response_code(400);
    }
    $response = [
        'success' => false,
        'message' => $e->getMessage(),
        'data' => null,
    ];
}

echo json_encode($response);
