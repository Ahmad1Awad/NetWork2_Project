<?php
header('Content-Type: application/json');

$icmp_oids = [
    'icmpInMsgs' => '1.3.6.1.2.1.5.1',
    'icmpInErrors' => '1.3.6.1.2.1.5.2',
    'icmpOutMsgs' => '1.3.6.1.2.1.5.14',
    'icmpOutErrors' => '1.3.6.1.2.1.5.15'
];

$hostname = '127.0.0.1';
$community = 'public';
$results = [];

foreach ($icmp_oids as $name => $oid) {
    $val = @snmpget($hostname, $community, $oid . '.0');
    $val = preg_replace('/^[^:]+:\s*/', '', $val);
    $results[$name] = $val;
}

echo json_encode($results);
?>
