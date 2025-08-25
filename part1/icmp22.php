<?php

$icmp_oids = [
    'icmpInMsgs'             => '1.3.6.1.2.1.5.1',
    'icmpInErrors'           => '1.3.6.1.2.1.5.2',
    'icmpInDestUnreachs'     => '1.3.6.1.2.1.5.3',
    'icmpInTimeExcds'        => '1.3.6.1.2.1.5.4',
    'icmpInParmProbs'        => '1.3.6.1.2.1.5.5',
    'icmpInSrcQuenchs'       => '1.3.6.1.2.1.5.6',
    'icmpInRedirects'        => '1.3.6.1.2.1.5.7',
    'icmpInEchos'            => '1.3.6.1.2.1.5.8',
    'icmpInEchoReps'         => '1.3.6.1.2.1.5.9',
    'icmpInTimestamps'       => '1.3.6.1.2.1.5.10',
    'icmpInTimestampReps'    => '1.3.6.1.2.1.5.11',
    'icmpInAddrMasks'        => '1.3.6.1.2.1.5.12',
    'icmpInAddrMaskReps'     => '1.3.6.1.2.1.5.13',
    'icmpOutMsgs'            => '1.3.6.1.2.1.5.14',
    'icmpOutErrors'          => '1.3.6.1.2.1.5.15',
    'icmpOutDestUnreachs'    => '1.3.6.1.2.1.5.16',
    'icmpOutTimeExcds'       => '1.3.6.1.2.1.5.17',
    'icmpOutParmProbs'       => '1.3.6.1.2.1.5.18',
    'icmpOutSrcQuenchs'      => '1.3.6.1.2.1.5.19',
    'icmpOutRedirects'       => '1.3.6.1.2.1.5.20',
    'icmpOutEchos'           => '1.3.6.1.2.1.5.21',
    'icmpOutEchoReps'        => '1.3.6.1.2.1.5.22',
    'icmpOutTimestamps'      => '1.3.6.1.2.1.5.23',
    'icmpOutTimestampReps'   => '1.3.6.1.2.1.5.24',
    'icmpOutAddrMasks'       => '1.3.6.1.2.1.5.25',
    'icmpOutAddrMaskReps'    => '1.3.6.1.2.1.5.26',
];

$get_results = [];
foreach ($icmp_oids as $name => $oid) {
    $value = @snmp2_get("127.0.0.1", "public", $oid . ".0");
    if ($value === false) {
        $value = "No data";
    } else {
        $value = preg_replace('/^[^:]+:\s*/', '', $value);
    }
    $get_results[$name] = $value;
}

$walk_data = @snmp2_walk("127.0.0.1", "public", "1.3.6.1.2.1.5");
$walk_results = [];
$i = 0;
foreach ($icmp_oids as $name => $oid) {
    if (isset($walk_data[$i])) {
        $val = preg_replace('/^[^:]+:\s*/', '', $walk_data[$i]);
        $walk_results[$name] = $val;
    } else {
        $walk_results[$name] = "No data";
    }
    $i++;
}

?>

<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: Arial, sans-serif;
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
        .tables {
            display: flex;
            gap: 40px;
        }
        table {
            border-collapse: collapse;
            background-color: #e8f5e9; 
            border: 1px solid #ccc;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 8px 12px;
        }
        h2 {
            color: #388E3C; 
        }
    </style>
</head>
<body>

<div class="nav-buttons">
    <button onclick="window.location.href='tcpcon.php'">TCP</button>
    <button onclick="window.location.href='systemg.php'">SystemG</button>
</div>

<div class="tables">
    <div>
        <h2>ICMP Table using SNMP Get</h2>
        <table>
            <tr><th>ICMP Object</th><th>Get Result</th></tr>
            <?php foreach ($get_results as $key => $val): ?>
                <tr><td><?= $key ?></td><td><?= $val ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>

    <div>
        <h2>ICMP Table using SNMP Walk</h2>
        <table>
            <tr><th>ICMP Object</th><th>Walk Result</th></tr>
            <?php foreach ($walk_results as $key => $val): ?>
                <tr><td><?= $key ?></td><td><?= $val ?></td></tr>
            <?php endforeach; ?>
        </table>
    </div>
</div>

</body>
</html>
