<?php
header('Content-Type: application/json');

$hostname = '127.0.0.1';
$community_write = 'public';
$community_read = 'public';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['sysContact']) && !empty($_POST['sysName']) && !empty($_POST['sysLocation'])) {
        $sysContact = $_POST['sysContact'];
        $sysName = $_POST['sysName'];
        $sysLocation = $_POST['sysLocation'];

        $resultContact = @snmpset($hostname, $community_write, '.1.3.6.1.2.1.1.4.0', 's', $sysContact);
        $resultName = @snmpset($hostname, $community_write, '.1.3.6.1.2.1.1.5.0', 's', $sysName);
        $resultLocation = @snmpset($hostname, $community_write, '.1.3.6.1.2.1.1.6.0', 's', $sysLocation);

        if ($resultContact && $resultName && $resultLocation) {
            echo json_encode(['status' => 'success', 'message' => 'System information updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update system information']);
        }
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Please provide all fields']);
    }
} else {
    echo json_encode(['status' => 'error', 'message' => 'Invalid request method']);
}
?>
