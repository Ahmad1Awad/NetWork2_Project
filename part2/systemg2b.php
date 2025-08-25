<?php
header('Content-Type: application/json');

$hostname = '127.0.0.1';
$community = 'public';

function cleanSnmpValue($value) {
    return preg_replace('/^STRING:\s*/', '', $value);
}

$data = [
    'sysContact'  => cleanSnmpValue(@snmpget($hostname, $community, '.1.3.6.1.2.1.1.4.0')),
    'sysName'     => cleanSnmpValue(@snmpget($hostname, $community, '.1.3.6.1.2.1.1.5.0')),
    'sysLocation' => cleanSnmpValue(@snmpget($hostname, $community, '.1.3.6.1.2.1.1.6.0')),
    'sysDescr'    => @snmpget($hostname, $community, '.1.3.6.1.2.1.1.1.0'),
    'sysUpTime'   => @snmpget($hostname, $community, '.1.3.6.1.2.1.1.3.0'),
    'sysObjectID' => @snmpget($hostname, $community, '.1.3.6.1.2.1.1.2.0'),
];

echo json_encode($data);
?>
