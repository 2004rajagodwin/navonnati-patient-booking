<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use KHT\KHTApiClient;
use KHT\Security;

$path = KHT_PATIENT_REG_PATH;
$url = rtrim(BASE_URL, '/') . '/' . ltrim($path, '/');
echo "URL={$url}\n";

// Same shape as api.php patientRegistration from the screenshot form
$dob = Security::normalizeDobForRegistration('2026-05-13');
$payload = [
    'Code' => '',
    'Salutation' => '1',
    'FName' => 'Godwin',
    'MName' => '',
    'LName' => 'S',
    'Gender' => 'M',
    'DOB' => $dob,
    'Age' => Security::calculateAge($dob),
    'PatientCategory_ID' => '',
    'OrgId' => '',
    'Nextofkin' => '',
    'Address1' => '2/242, Nallamalpuram',
    'Address2' => '',
    'Area' => '',
    'District' => '1',
    'State' => '1',
    'Country' => '1',
    'PinCode' => '000000',
    'MobileNo' => '9751057785',
    'Fax_number' => '',
    'EmailId' => 'hgesportstamil@gmail.com',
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
    'Hospital_id' => '1',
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

// Fix Age to Postman style
$years = (int)filter_var($payload['Age'], FILTER_SANITIZE_NUMBER_INT);
$payload['Age'] = $years . ' Years';
// Use a past DOB for a valid patient age (screenshot had future DOB)
$payload['DOB'] = '1995-08-15';
$payload['Age'] = '30 Years';

$client = new KHTApiClient();
$ref = new ReflectionClass($client);
$m = $ref->getMethod('getToken');
$m->setAccessible(true);
$token = $m->invoke($client);
echo "TOKEN_OK=" . (strlen($token) > 10 ? '1' : '0') . "\n";

function tryReq(string $label, string $url, string $method, array $headers, array $payload): void
{
    echo "\n=== {$label} ===\n";
    $ch = curl_init($url);
    $opts = [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT => 45,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_HEADER => true,
    ];
    if (strtoupper($method) === 'POST') {
        $opts[CURLOPT_POST] = true;
        $opts[CURLOPT_POSTFIELDS] = json_encode($payload);
    } else {
        $opts[CURLOPT_CUSTOMREQUEST] = 'GET';
        $opts[CURLOPT_POSTFIELDS] = json_encode($payload);
    }
    curl_setopt_array($ch, $opts);
    $raw = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $hs = (int)curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    curl_close($ch);
    $body = substr((string)$raw, $hs);
    echo "HTTP={$code}\n";
    echo "BODY=" . substr(preg_replace('/\s+/', ' ', $body), 0, 400) . "\n";
    $j = json_decode($body, true);
    echo "JSON=" . (is_array($j) ? json_encode($j) : 'NO') . "\n";
}

$jsonHeaders = ['Content-Type: application/json', 'Accept: application/json'];
$authHeaders = array_merge($jsonHeaders, ['Authorization: Bearer ' . $token, 'hospitalid: 1']);
$clientHeaders = array_merge($jsonHeaders, ['hospitalid: 1']);

tryReq('A GET no auth no hospitalid (Postman)', $url, 'GET', $jsonHeaders, $payload);
tryReq('B GET auth+hospitalid', $url, 'GET', $authHeaders, $payload);
tryReq('C POST auth+hospitalid', $url, 'POST', $authHeaders, $payload);
tryReq('D POST no auth', $url, 'POST', $jsonHeaders, $payload);

// Also try current client method
echo "\n=== E via KHTApiClient::patientRegistration ===\n";
try {
    $res = $client->patientRegistration($payload);
    echo "OK=" . json_encode($res) . "\n";
} catch (Throwable $e) {
    echo "ERR=" . $e->getMessage() . "\n";
}
