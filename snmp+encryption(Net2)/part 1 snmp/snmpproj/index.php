<?php
?>
<!doctype html>
<html>
<head>
<meta charset="utf-8">
<title>SNMP Manager - Main</title>
<link rel="stylesheet" href="styles.css">
</head>
<body>
<div class="container">
  <header><h1>SNMP Manager</h1></header>
  <nav>
    <a href="index.php">Home</a> |
    <a href="page1.php">Page1 - System</a> |
    <a href="page2.php">Page2 - TCP Table</a> |
    <a href="page3.php">Page3 - TCP Stats (Get vs Walk)</a> |
  </nav>

  <main>
    <h2>Welcome</h2>
    <p>A simple PHP SNMP manager. Your SNMP agent is set to <strong>localhost</strong> and community is <strong>public</strong> (read & write).</p>

    <ul>
      <li><strong>Page1:</strong> Display System Group (except sysServices). sysContact, sysName, sysLocation are editable (SNMP SET).</li>
      <li><strong>Page2:</strong> Show TCP Connection Table (OID: 1.3.6.1.2.1.6.13).</li>
      <li><strong>Page3:</strong> TCP group statistics displayed side-by-side: Get (snmp2_get loop) vs Walk (snmp2_walk).</li>
    </ul>
  </main>

  <footer>SNMP Manager • Localhost</footer>
</div>
</body>
</html>
