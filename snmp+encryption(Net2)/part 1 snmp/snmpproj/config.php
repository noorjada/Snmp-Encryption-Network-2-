<?php

$agent = '127.0.0.1';  // localhost

$community_ro = 'public';    // read-only
$community_rw = 'public';   // read-write

// snmp param
$timeout = 1000000; 
$retries = 3;        

$snmp_version = 2;

error_reporting(E_ALL);
ini_set('display_errors', 1);
?>