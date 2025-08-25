<?php
header('Content-Type: application/json');

$hostname = '127.0.0.1';
$community = 'public';
$oid = '1.3.6.1.2.1.6.13';

$result = @snmpwalk($hostname, $community, $oid);
$data = [];

if ($result !== false) {
    foreach ($result as $index => $entry) {
        $parts = explode(" ", $entry);
        $connection = $parts[0];
        $state = isset($parts[1]) ? $parts[1] : "No State Info";
        $data[] = ['connection' => $connection, 'state' => $state];
    }
}

echo json_encode($data);
?>
