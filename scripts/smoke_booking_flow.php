<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use KHT\KHTApiClient;

$c = new KHTApiClient();
echo 'BASE_URL=' . BASE_URL . PHP_EOL;

$spec = $c->getSpecialisation();
$specs = is_array($spec['Data'] ?? null) ? $spec['Data'] : [];
echo 'spec_count=' . count($specs) . PHP_EOL;

$specId = null;
$specName = '';
foreach ($specs as $row) {
    $n = trim($row['Name'] ?? '');
    if (strcasecmp($n, 'DENTAL SURGEON') === 0) {
        $specId = (string)$row['ID'];
        $specName = $n;
        break;
    }
}
if (!$specId) {
    foreach ($specs as $row) {
        $n = trim($row['Name'] ?? '');
        if ($n !== '' && !preg_match('/^(A|AA|AAA|TEST)$/i', $n)) {
            $specId = (string)$row['ID'];
            $specName = $n;
            break;
        }
    }
}
echo "spec={$specId} {$specName}\n";

$docs = $c->getSpecialisationForDoctor($specId);
$doc = null;
foreach (($docs['Data'] ?? []) as $row) {
    $n = trim($row['Name'] ?? '');
    if ($n !== '' && !preg_match('/SELF/i', $n)) {
        $doc = $row;
        break;
    }
}
if (!$doc) {
    echo "ERROR=no doctors\n";
    exit(1);
}
$docId = (string)$doc['ID'];
echo 'doctor=' . $docId . ' ' . trim($doc['Name'] ?? '') . PHP_EOL;

$from = date('d-m-Y');
$to = date('d-m-Y', strtotime('+14 days'));
$days = $c->getDocAppointAvailableDays($from, $to, $docId, '10');
$dayRows = is_array($days['Data'] ?? null) ? $days['Data'] : [];
echo 'available_days=' . count($dayRows) . PHP_EOL;

$dmy = null;
foreach ($dayRows as $d) {
    if (strtoupper(trim($d['AptStatus'] ?? '')) !== 'Y') {
        continue;
    }
    $appt = $d['ApptDate'] ?? '';
    if (preg_match('/^\d{4}-\d{2}-\d{2}/', $appt)) {
        $p = explode('-', substr($appt, 0, 10));
        $dmy = $p[2] . '-' . $p[1] . '-' . $p[0];
    } elseif (preg_match('/^\d{2}-\d{2}-\d{4}$/', $appt)) {
        $dmy = $appt;
    }
    if ($dmy) {
        break;
    }
}
if (!$dmy) {
    echo "ERROR=no available date\n";
    exit(1);
}
echo "date={$dmy}\n";

$slots = $c->getDoctorAppointments($docId, $dmy);
$available = 0;
$sample = null;
foreach (($slots['Data'] ?? []) as $s) {
    if (strcasecmp($s['SlotStatus'] ?? '', 'Available') === 0) {
        $available++;
        if (!$sample) {
            $sample = $s;
        }
    }
}
echo "available_slots={$available}\n";
if ($sample) {
    echo 'sample_slot=' . ($sample['FromTime'] ?? '') . '-' . ($sample['ToTime'] ?? '') . PHP_EOL;
}

$sal = $c->getSalutation();
echo 'salutations=' . count($sal['Data'] ?? []) . PHP_EOL;

echo "FLOW_OK\n";
