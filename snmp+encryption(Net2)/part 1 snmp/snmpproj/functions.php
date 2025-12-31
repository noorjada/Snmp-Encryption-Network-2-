<?php
require_once 'config.php';

function clean_snmp_value($val){
    if($val === false || $val === null) return '';
    
    if(is_object($val)){
        $val = $val->value ?? '';
    }
    
    $val = trim($val);
    $val = trim($val, '"\'');
    $val = trim($val);
    
    if(strpos($val, ':') !== false){
        $parts = explode(':', $val, 2);
        $val = trim($parts[1]);
    }
    return $val;
}

function snmp_get_multi($agent, $community, $oids){
    $results = [];
    foreach($oids as $name => $oid){
        $res = @snmp2_get($agent, $community, $oid);
        $results[$name] = ($res === false) ? '' : clean_snmp_value($res);
    }
    return $results;
}

function snmp_walk_clean($agent, $community, $oid){
    $raw = @snmp2_walk($agent, $community, $oid);
    if($raw === false) return [];
    $out = [];
    foreach($raw as $r){
        $out[] = clean_snmp_value($r);
    }
    return $out;
}
?>
