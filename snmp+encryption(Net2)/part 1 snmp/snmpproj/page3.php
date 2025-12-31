<?php
require_once 'config.php';
require_once 'functions.php';

$base = '1.3.6.1.2.1.6.';

$names = [
  1=>'RtoAlgorithm',2=>'RtoMin',3=>'RtoMax',4=>'MaxConn',5=>'ActiveOpens',
  6=>'PassiveOpens',7=>'AttemptFails',8=>'EstabResets',9=>'CurrEstab',10=>'InSegs',
  11=>'OutSegs',12=>'RetransSegs',13=>'ConnTable',14=>'InErrs',15=>'OutRsts'
];

$types = [
  1=>'INTEGER',
  2=>'INTEGER',
  3=>'INTEGER',
  4=>'INTEGER',
  5=>'COUNTER32',
  6=>'COUNTER32',
  7=>'COUNTER32',
  8=>'COUNTER32',
  9=>'GAUGE32',
 10=>'COUNTER32',
 11=>'COUNTER32',
 12=>'COUNTER32',
 13=>'TABLE',
 14=>'COUNTER32',
 15=>'COUNTER32'
];

$getResults = [];
foreach($names as $id => $name){
    $oid = $base . $id . '.0';
    $res = @snmp2_get($agent, $community_ro, $oid);
    $getResults[$id] = ($res === false) ? '' : trim($res);
}

@snmp_set_valueretrieval(SNMP_VALUE_PLAIN);
$walkAssoc = @snmp2_walk($agent, $community_ro, '1.3.6.1.2.1.6');
$walkResults = [];
if($walkAssoc !== false){
    foreach($walkAssoc as $oid => $val){
        $parts = explode('.', trim($oid, '.'));
        $last = array_pop($parts);
        if($last === '0') $last = array_pop($parts);
        $n = intval($last);
        if($n >=1 && $n <= 15 && isset($names[$n])){
            $walkResults[$n] = clean_snmp_value($val);
        }
    }
}

foreach($names as $k => $_){ if(!isset($getResults[$k])) $getResults[$k] = ''; if(!isset($walkResults[$k])) $walkResults[$k] = ''; }
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>Page3 - TCP Stats</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <header><h1>Page3 - TCP Group Statistics</h1></header>
  <nav>
    <a href="index.php">Home</a> |
    <a href="page1.php">Page1</a> |
    <a href="page2.php">Page2</a> |
    <a href="page3.php">Page3</a> |
  </nav>

  <main>

    <h3>TCP Group: Get Table</h3>
    <table class="stats">
      <thead><tr><th>ID</th><th>Name</th><th>Value (Get)</th></tr></thead>
      <tbody>
        <?php foreach($names as $id => $name): ?>
          <tr>
            <td><?php echo $id; ?></td>
            <td><?php echo htmlspecialchars($name); ?></td>
            <td><?php echo htmlspecialchars($getResults[$id]); ?> <span style="color: #888; font-size: 90%;">(<?php echo isset($types[$id]) ? $types[$id] : ''; ?>)</span></td>
          </tr>
        <?php endforeach; ?>
      </tbody>
    </table>

    <div class="pager">
      <a href="page2.php">&laquo; Previous</a>
      <a href="page4.php">Next &raquo;</a>
    </div>
  </main>

  <footer>SNMP Manager</footer>
</div>
</body>
</html>
