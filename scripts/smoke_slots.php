<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use KHT\KHTApiClient;

$client = new KHTApiClient();
$date = date('d-m-Y', strtotime('+1 day'));
$docId = '205'; // Sharath ENT from sample
$result = $client->getDoctorAppointments($docId, $date);
echo 'date=' . $date . PHP_EOL;
echo 'status=' . json_encode($result['Status'] ?? $result['status'] ?? null) . PHP_EOL;
echo 'slots=' . count($result['Data'] ?? []) . PHP_EOL;
if (!empty($result['Data'][0])) {
    echo 'sample=' . json_encode($result['Data'][0]) . PHP_EOL;
}
