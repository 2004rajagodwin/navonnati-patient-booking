<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use KHT\KHTApiClient;
use KHT\Security;

echo 'csrf=' . Security::csrfToken() . PHP_EOL;

try {
    $client = new KHTApiClient();
    $result = $client->getDoctorDetails();
    echo 'status=' . json_encode($result['Status'] ?? $result['status'] ?? null) . PHP_EOL;
    echo 'availability_count=' . count($result['Availability'] ?? []) . PHP_EOL;
    if (!empty($result['Availability'][0])) {
        echo 'sample_doctor=' . trim($result['Availability'][0]['DoctorName'] ?? '') . PHP_EOL;
    }
    echo "OK\n";
} catch (Throwable $e) {
    echo 'ERROR=' . $e->getMessage() . PHP_EOL;
    exit(1);
}
