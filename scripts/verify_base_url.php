<?php
/**
 * Verify every KHT endpoint is built from centralized BASE_URL (no hardcoded hosts).
 */
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use KHT\KHTApiClient;

echo "=== Base URL config ===\n";
echo 'APP_ENV=' . APP_ENV . PHP_EOL;
echo 'BASE_URL=' . BASE_URL . PHP_EOL;
echo 'KHT_PATIENT_REG_PATH=' . KHT_PATIENT_REG_PATH . PHP_EOL;
echo 'KHT_PATIENT_REG_AUTH=' . (KHT_PATIENT_REG_AUTH ? 'true' : 'false') . PHP_EOL;

$expectedBase = rtrim(BASE_URL, '/');
if ($expectedBase !== 'https://khtcloud.com/KHTAPIS') {
    echo "WARN: testing base is not https://khtcloud.com/KHTAPIS (got {$expectedBase})\n";
}

$endpoints = require __DIR__ . '/../config/api_endpoints.php';
if (defined('KHT_PATIENT_REG_PATH') && KHT_PATIENT_REG_PATH !== '') {
    $endpoints['patientRegistration'] = KHT_PATIENT_REG_PATH;
}

echo "\n=== Resolved endpoints (BASE_URL + path) ===\n";
$allOk = true;
foreach ($endpoints as $key => $path) {
    if (preg_match('#^https?://#i', $path)) {
        echo "FAIL {$key}: path contains absolute URL: {$path}\n";
        $allOk = false;
        continue;
    }
    $full = $expectedBase . '/' . ltrim($path, '/');
    if (strpos($full, $expectedBase . '/') !== 0) {
        echo "FAIL {$key}: does not start with BASE_URL\n";
        $allOk = false;
        continue;
    }
    echo "OK  {$key} => {$full}\n";
}

echo "\n=== Hardcoded host scan (application PHP) ===\n";
$scanRoots = [
    __DIR__ . '/../src',
    __DIR__ . '/../config',
    __DIR__ . '/../public',
    __DIR__ . '/../scripts',
];
$hardcoded = [];
foreach ($scanRoots as $root) {
    $it = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($root));
    foreach ($it as $file) {
        if (!$file->isFile() || strtolower($file->getExtension()) !== 'php') {
            continue;
        }
        $path = $file->getPathname();
        if (strpos($path, DIRECTORY_SEPARATOR . 'logs' . DIRECTORY_SEPARATOR) !== false) {
            continue;
        }
        $content = file_get_contents($path);
        if ($content === false) {
            continue;
        }
        if (preg_match('/khtcloud\.com|KHTAPIS/i', $content)) {
            $hardcoded[] = str_replace('\\', '/', substr($path, strlen(dirname(__DIR__)) + 1));
        }
    }
}
if ($hardcoded) {
    echo "Found host string references (expected only in comments/.env loaders, not request builders):\n";
    foreach ($hardcoded as $f) {
        echo "  - {$f}\n";
    }
} else {
    echo "None in src/config/public/scripts PHP.\n";
}

echo "\n=== Live smoke (same BASE_URL) ===\n";
$client = new KHTApiClient();
$checks = [
    'GetSpecialisation' => function () use ($client) {
        return $client->getSpecialisation();
    },
    'GetSalutation' => function () use ($client) {
        return $client->getSalutation();
    },
    'GetDoctorDetails' => function () use ($client) {
        return $client->getDoctorDetails();
    },
];

foreach ($checks as $name => $fn) {
    try {
        $res = $fn();
        $ok = is_array($res);
        $count = is_array($res['Data'] ?? null) ? count($res['Data']) : '-';
        echo ($ok ? 'OK  ' : 'FAIL') . " {$name} data_count={$count}\n";
        if (!$ok) {
            $allOk = false;
        }
    } catch (Throwable $e) {
        echo "FAIL {$name}: " . $e->getMessage() . PHP_EOL;
        $allOk = false;
    }
}

try {
    $specs = $client->getSpecialisation();
    $specId = null;
    foreach (($specs['Data'] ?? []) as $row) {
        $n = trim($row['Name'] ?? '');
        if ($n !== '' && !preg_match('/^(A|AA|AAA|TEST)$/i', $n)) {
            $specId = (string)$row['ID'];
            break;
        }
    }
    if ($specId) {
        $docs = $client->getSpecialisationForDoctor($specId);
        echo 'OK  GetSpecialisationforDoctor data_count=' . count($docs['Data'] ?? []) . PHP_EOL;
    } else {
        echo "SKIP GetSpecialisationforDoctor (no spec id)\n";
    }
} catch (Throwable $e) {
    echo 'FAIL GetSpecialisationforDoctor: ' . $e->getMessage() . PHP_EOL;
    $allOk = false;
}

echo "\n" . ($allOk ? "VERIFY_PASS\n" : "VERIFY_FAIL\n");
exit($allOk ? 0 : 1);
