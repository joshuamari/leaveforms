<?php
#region Require Database Connections
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables
$mode=$_POST['mode'];
$empNum=$_POST['empNum'];
$output='';
if($grp == ''){
  $grpStmt= "";
}
else{
    $grpStmt="ORDER BY fldBU";
}

$myGroups=array();
if($mode=="1" && $empNum!=$kdtAdmin){
    $groupsQ="SELECT * FROM formspic WHERE fldEmployeeNum='$empNum' $grpStmt";
    $groupsStmt=$connkdt->query($groupsQ);
    $gArr=$groupsStmt->fetchAll();
    foreach($gArr AS $gInfo){
        $ug=unserialize($gInfo['fldGroups']);
        $myGroups=$ug;
    }
}
#endregion

#region main

$groupsQuery= "SELECT * FROM kdtbu WHERE fldDepartment<>'' AND fldBU<>'SHI' ";
$groupsStmt = $connkdt->query($groupsQuery);
while($rowgrp = $groupsStmt->fetch()){
    $grp=$rowgrp['fldBU'];
    if($mode=="1" && !in_array($grp,$myGroups) && !in_array($empNum,$allAccess)){
        continue;
    }
    $output.='<option>ALL</option><option>'.$rowgrp['fldBU'].'</option>';
}
#endregion

#region function

#endregion
echo $output;
?>