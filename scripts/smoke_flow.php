<?php
require __DIR__ . '/../vendor/autoload.php';
require __DIR__ . '/../config/config.php';

use KHT\KHTApiClient;

$c = new KHTApiClient();

$spec = $c->getSpecialisation();
echo 'spec_count=' . count($spec['Data'] ?? []) . PHP_EOL;
$first = null;
foreach (($spec['Data'] ?? []) as $row) {
    $n = trim($row['Name'] ?? '');
    if (stripos($n, 'DENTAL') !== false) {
        $first = $row;
        break;
    }
}
if (!$first) {
    $first = $spec['Data'][0] ?? null;
}
if ($first) {
    echo 'first_spec=' . ($first['ID'] ?? '') . ' ' . trim($first['Name'] ?? '') . PHP_EOL;
    $docs = $c->getSpecialisationForDoctor((string)$first['ID']);
    $doc = null;
    foreach (($docs['Data'] ?? []) as $row) {
        $n = trim($row['Name'] ?? '');
        if ($n !== '' && !preg_match('/SELF/i', $n)) {
            $doc = $row;
            break;
        }
    }
    echo 'doctors_for_spec=' . count($docs['Data'] ?? []) . PHP_EOL;
    if ($doc && !empty($doc['ID'])) {
        $id = (string)$doc['ID'];
        $prof = $c->getDoctorProfile($id);
        echo 'profile=' . trim($prof['Data'][0]['Name'] ?? 'n/a') . PHP_EOL;
        $from = date('d-m-Y');
        $to = date('d-m-Y', strtotime('+7 days'));
        $days = $c->getDocAppointAvailableDays($from, $to, $id, '10');
        echo 'available_days_rows=' . count($days['Data'] ?? []) . PHP_EOL;
        $date = date('d-m-Y', strtotime('+1 day'));
        foreach (($days['Data'] ?? []) as $d) {
            if (strtoupper(trim($d['AptStatus'] ?? '')) === 'Y') {
                $appt = $d['ApptDate'] ?? '';
                if (preg_match('/^\d{4}-\d{2}-\d{2}/', $appt)) {
                    $p = explode('-', substr($appt, 0, 10));
                    $date = $p[2] . '-' . $p[1] . '-' . $p[0];
                }
                break;
            }
        }
        $slots = $c->getDoctorAppointments($id, $date);
        echo 'slots=' . count($slots['Data'] ?? []) . ' status=' . json_encode($slots['Status'] ?? $slots['status'] ?? null) . PHP_EOL;
    }
}
echo "OK\n";
