<?php
require_once 'config.php';
require_once 'functions.php';

// state mapping
$tcpStates = [
    1 => 'closed',
    2 => 'listen',
    3 => 'synSent',
    4 => 'synReceived',
    5 => 'established',
    6 => 'finWait1',
    7 => 'finWait2',
    8 => 'closeWait',
    9 => 'lastAck',
    10 => 'closing',
    11 => 'timeWait',
    12 => 'deleteTCB'
];

$connections = [];
$error = null;

$tcpConnEntryOid = '1.3.6.1.2.1.6.13.1';

$states = @snmp2_walk($agent, $community_ro, $tcpConnEntryOid . '.1');
$localAddrs = @snmp2_walk($agent, $community_ro, $tcpConnEntryOid . '.2');
$localPorts = @snmp2_walk($agent, $community_ro, $tcpConnEntryOid . '.3');
$remoteAddrs = @snmp2_walk($agent, $community_ro, $tcpConnEntryOid . '.4');
$remotePorts = @snmp2_walk($agent, $community_ro, $tcpConnEntryOid . '.5');

if($states !== false && is_array($states) && count($states) > 0){
    $statesArr = array_values($states);
    $localAddrsArr = $localAddrs ? array_values($localAddrs) : [];
    $localPortsArr = $localPorts ? array_values($localPorts) : [];
    $remoteAddrsArr = $remoteAddrs ? array_values($remoteAddrs) : [];
    $remotePortsArr = $remotePorts ? array_values($remotePorts) : [];
    
    foreach($statesArr as $idx => $stateVal){
        $stateVal = clean_snmp_value($stateVal);
        $stateNum = intval($stateVal);
        
        $connections[] = [
            'state' => isset($tcpStates[$stateNum]) ? $tcpStates[$stateNum] : $stateVal,
            'localAddress' => isset($localAddrsArr[$idx]) ? clean_snmp_value($localAddrsArr[$idx]) : '0.0.0.0',
            'localPort' => isset($localPortsArr[$idx]) ? clean_snmp_value($localPortsArr[$idx]) : '0',
            'remoteAddress' => isset($remoteAddrsArr[$idx]) ? clean_snmp_value($remoteAddrsArr[$idx]) : '0.0.0.0',
            'remotePort' => isset($remotePortsArr[$idx]) ? clean_snmp_value($remotePortsArr[$idx]) : '0'
        ];
    }
} else {
    $error = "TCP Connection Table (OID 1.3.6.1.2.1.6.13) is not available via SNMP on this system.";
    
    $tcpCurrEstab = @snmp2_get($agent, $community_ro, '1.3.6.1.2.1.6.9.0');
    if($tcpCurrEstab !== false){
        $tcpCurrEstab = clean_snmp_value($tcpCurrEstab);
        $error .= " However, TCP statistics show there are currently <strong>$tcpCurrEstab</strong> established connections.";
    }
}
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Page2 - TCP Connection Table</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <header><h1>Page2 - TCP Connection Table</h1></header>
  <nav>
    <a href="index.php">Home</a> |
    <a href="page1.php">Page1</a> |
    <a href="page2.php">Page2</a> |
    <a href="page3.php">Page3</a>
  </nav>

  <main>
    <h3>TCP Connection Table (OID: 1.3.6.1.2.1.6.13)</h3>
    
    <?php if($error): ?>
      <div class="warning-box">
        <h4>TCP Connection Table Not Available</h4>
        <p><?php echo $error; ?></p>
        <p><strong>Note:</strong> Many Windows SNMP implementations do not expose the TCP connection table via SNMP for security reasons. This is normal behavior.</p>
        <p>You can still see TCP statistics on <a href="page3.php">Page 3</a>.</p>
      </div>
    <?php endif; ?>
    
    <?php if(count($connections) > 0): ?>
      <p>Total Connections: <strong><?php echo count($connections); ?></strong></p>
      
      <table>
        <thead>
          <tr>
            <th>#</th>
            <th>State</th>
            <th>Local Address</th>
            <th>Local Port</th>
            <th>Remote Address</th>
            <th>Remote Port</th>
          </tr>
        </thead>
        <tbody>
          <?php $i = 1; foreach($connections as $conn): ?>
            <tr>
              <td><?php echo $i++; ?></td>
              <td>
                <span class="state-badge state-<?php echo htmlspecialchars($conn['state']); ?>">
                  <?php echo htmlspecialchars($conn['state']); ?>
                </span>
              </td>
              <td><?php echo htmlspecialchars($conn['localAddress']); ?></td>
              <td><?php echo htmlspecialchars($conn['localPort']); ?></td>
              <td><?php echo htmlspecialchars($conn['remoteAddress']); ?></td>
              <td><?php echo htmlspecialchars($conn['remotePort']); ?></td>
            </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    <?php else: ?>
      <div class="info-box">
        <h4>No TCP Connections Found</h4>
        <p>The SNMP TCP connection table is either not available or contains no data.</p>
      </div>
    <?php endif; ?>

    <div class="pager">
      <a href="page1.php">&laquo; Previous</a>
      <a href="page3.php">Next &raquo;</a>
    </div>
  </main>

  <footer>SNMP Manager</footer>
</div>
</body>
</html>
</style>
</body>
</html>