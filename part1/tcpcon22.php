<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>TCP Connection Table</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #e8f5e9; 
            padding: 20px;
        }

        h1 {
            color: #2e7d32; 
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background-color: white;
            box-shadow: 0 0 10px rgba(0,0,0,0.1);
        }

        th, td {
            border: 1px solid #ccc;
            padding: 8px 10px;
            text-align: center;
        }

        th {
            background-color: #4CAF50; 
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f1f8f2; 
        }

        .error {
            color: red;
            font-weight: bold;
        }

        .nav-buttons {
            margin-bottom: 20px;
        }

        .nav-buttons button {
            padding: 10px 20px;
            margin-right: 10px;
            background-color: #4CAF50; 
            border: none;
            color: white;
            cursor: pointer;
            border-radius: 5px;
        }

        .nav-buttons button:hover {
            background-color: #388E3C; 
        }
    </style>
</head>
<body>

<h1>TCP Connection Table (SNMP)</h1>

<div class="nav-buttons">
    <button onclick="window.location.href='icmp.php'">ICMP</button>
    <button onclick="window.location.href='systemg.php'">SystemG</button>
</div>

<?php
$community = 'public';
$host = '127.0.0.1';
$oid = '1.3.6.1.2.1.6.13';

$result = @snmpwalk($host, $community, $oid);

if ($result === false) {
    echo "<p class='error'>Error: Unable to fetch the TCP table. Check SNMP settings.</p>";
} else {
    echo "<h3>Raw SNMP Response:</h3>";

    echo "<table>";
    echo "<tr><th>Connection No</th><th>State</th></tr>";

    foreach ($result as $index => $entry) {
        $parts = explode(" ", $entry);
        $connection = $parts[0];
        $state = isset($parts[1]) && !empty($parts[1]) ? $parts[1] : "No State Info";

        echo "<tr><td>$connection</td><td>$state</td></tr>";
    }

    echo "</table>";
}
?>

</body>
</html>
