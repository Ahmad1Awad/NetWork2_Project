<?php

$hostname = '127.0.0.1';
$community = 'public';
$community_write = 'public';

$object_id_sysContact = '.1.3.6.1.2.1.1.4.0';
$object_id_sysName = '.1.3.6.1.2.1.1.5.0';
$object_id_sysLocation = '.1.3.6.1.2.1.1.6.0';
$object_id_sysDescr = '.1.3.6.1.2.1.1.1.0';
$object_id_sysUpTime = '.1.3.6.1.2.1.1.3.0';
$object_id_sysObjectID = '.1.3.6.1.2.1.1.2.0';

function cleanSnmpValue($value) {
    return preg_replace('/^STRING:\s*/', '', $value);
}

$sysContact = cleanSnmpValue(snmpget($hostname, $community, $object_id_sysContact));
$sysName = cleanSnmpValue(snmpget($hostname, $community, $object_id_sysName));
$sysLocation = cleanSnmpValue(snmpget($hostname, $community, $object_id_sysLocation));
$sysDescr = snmpget($hostname, $community, $object_id_sysDescr);
$sysUpTime = snmpget($hostname, $community, $object_id_sysUpTime);
$sysObjectID = snmpget($hostname, $community, $object_id_sysObjectID);

if ($sysContact === FALSE || $sysName === FALSE || $sysLocation === FALSE || $sysDescr === FALSE || $sysUpTime === FALSE || $sysObjectID === FALSE) {
    echo "Error: No response from SNMP agent.";
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!empty($_POST['sysContact']) && !empty($_POST['sysName']) && !empty($_POST['sysLocation'])) {
        $new_sysContact = $_POST['sysContact'];
        $new_sysName = $_POST['sysName'];
        $new_sysLocation = $_POST['sysLocation'];

        snmpset($hostname, $community_write, $object_id_sysContact, 's', $new_sysContact);
        snmpset($hostname, $community_write, $object_id_sysName, 's', $new_sysName);
        snmpset($hostname, $community_write, $object_id_sysLocation, 's', $new_sysLocation);

        $sysContact = cleanSnmpValue($new_sysContact);
        $sysName = cleanSnmpValue($new_sysName);
        $sysLocation = cleanSnmpValue($new_sysLocation);

        echo "System information updated successfully!";
    } else {
        echo "Please fill in all fields.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>SNMP System Information</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #e8f5e9; 
        }
        .container {
            max-width: 800px;
            margin: 0 auto;
        }
        h1 {
            text-align: center;
            color: #2e7d32; 
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #4CAF50; 
            color: white;
        }
        .form-container {
            margin-top: 20px;
        }
        .form-container input {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ddd;
            box-sizing: border-box;
        }
        .form-container button {
            background-color: #4CAF50; 
            color: white;
            padding: 10px 15px;
            border: none;
            cursor: pointer;
            width: 100%;
        }
        .form-container button:hover {
            background-color: #388E3C;
        }
        .nav-buttons {
            margin-top: 20px;
            text-align: center;
        }
        .nav-buttons button {
            padding: 10px 20px;
            margin: 5px;
            background-color: #4CAF50;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        .nav-buttons button:hover {
            background-color: #388E3C;
        }
    </style>
</head>
<body>

<div class="container">
    <h1>System Information</h1>

    <table>
        <tr>
            <th>System Contact</th>
            <td><?php echo htmlspecialchars($sysContact); ?></td>
        </tr>
        <tr>
            <th>System Name</th>
            <td><?php echo htmlspecialchars($sysName); ?></td>
        </tr>
        <tr>
            <th>System Location</th>
            <td><?php echo htmlspecialchars($sysLocation); ?></td>
        </tr>
        <tr>
            <th>System Description</th>
            <td><?php echo htmlspecialchars($sysDescr); ?></td>
        </tr>
        <tr>
            <th>System Uptime</th>
            <td><?php echo htmlspecialchars($sysUpTime); ?></td>
        </tr>
        <tr>
            <th>System Object ID</th>
            <td><?php echo htmlspecialchars($sysObjectID); ?></td>
        </tr>
    </table>

    <div class="form-container">
        <h2>Edit System Information</h2>
        <form method="POST">
            <label for="sysContact">System Contact:</label>
            <input type="text" name="sysContact" id="sysContact" value="<?php echo htmlspecialchars($sysContact); ?>" required>

            <label for="sysName">System Name:</label>
            <input type="text" name="sysName" id="sysName" value="<?php echo htmlspecialchars($sysName); ?>" required>

            <label for="sysLocation">System Location:</label>
            <input type="text" name="sysLocation" id="sysLocation" value="<?php echo htmlspecialchars($sysLocation); ?>" required>

            <button type="submit">Save Changes</button>
        </form>
    </div>

    <div class="nav-buttons">
        <button onclick="window.location.href='icmp.php'">ICMP</button>
        <button onclick="window.location.href='tcpcon.php'">TCP</button>
    </div>
</div>

</body>
</html>
