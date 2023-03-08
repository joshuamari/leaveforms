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
if(in_array($empNum,$allAccess)){
    $output="<option value=''>ALL</option>";
}

$myGroups=array();
if($empNum!=$kdtAdmin){
    // $groupsQ="SELECT * FROM formspic WHERE fldEmployeeNum='$empNum'";
    // $groupsStmt=$connkdt->query($groupsQ);
    // $gArr=$groupsStmt->fetchAll();
    // foreach($gArr AS $gInfo){
    //     $ug=unserialize($gInfo['fldGroups']);
    //     $myGroups=$ug;
    // }
    $groupsQ="SELECT fldGroups FROM emp_prof WHERE fldEmployeeNum='$empNum'";
    $groupsStmt=$connkdt->query($groupsQ);
    $groups=$groupsStmt->fetchColumn();
    $myGroups=explode("/",$groups);
}
#endregion

#region main

$groupsQuery= "SELECT * FROM kdtbu WHERE fldDepartment<>'' AND fldBU NOT IN ('SHI','DXT','INT') ORDER BY fldBU";
$groupsStmt = $connkdt->query($groupsQuery);
while($rowgrp = $groupsStmt->fetch()){
    $grp=$rowgrp['fldBU'];
    // if($mode=="1"){
    //     if(!in_array($grp,$myGroups) && !in_array($empNum,$allAccess)){
    //         continue;
    //     }
    // }
    // else{
    //     if(!in_array($grp,$myGroups)){
    //         continue;
    //     }
    // }
    if(!in_array($grp,$myGroups) && !in_array($empNum,$allAccess)){
        continue;
    }
    
    $output.='<option>'.$rowgrp['fldBU'].'</option>';
}
#endregion

#region function

#endregion
echo $output;
?>