<?php
#region Database Connection
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Initialize Variable
$top = $_REQUEST['top'];
$statusStatement='';
switch ($top){
    case "1":
        $statusStatement="WHERE l_remarks='1'"; 
        break;
    case "0":
        $statusStatement="WHERE l_remarks<>'1'"; 
        break;
    case "2":
        $statusStatement="WHERE l_remarks IS NULL"; 
        break;
}
$output = 0;

#endregion
#region Query Count
$countQuery = "SELECT * FROM leave_info $statusStatement";
$countStmt=$conn->query($countQuery);
$countArr=$countStmt->fetchAll();
foreach($countArr AS $cnts){
    $l_id = $cnts['l_id'];
    $leid=$cnts['l_eid'];
    $stat=$cnts['l_status'];
    $groupNiyaQ="SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum='$leid'";
    $groupNiyaStmt=$connkdt->query($groupNiyaQ);
    $groupNiya=$groupNiyaStmt->fetchColumn();
    // if(substr_count($cnts['l_status'],"1_")<2){
    //     continue;
    // }
    if(!checkApprove($l_id,$leid)){
        continue;
    }
    $output++;
}
#endregion

#region function
function checkApprove($lid,$eid){
    GLOBAL $conn;
    $req=getRequired($eid);
    $vool=TRUE;
    $checkQ="SELECT COUNT(*) FROM leave_accept WHERE fldLeaveID='$lid' AND fldAccept=1";
    $checkStmt=$conn->query($checkQ);
    $checkCount=$checkStmt->fetchColumn();
    if($checkCount!=$req){
        $vool=FALSE;
    }
    return $vool;

}
function getRequired($empid){
    GLOBAL $conn;
    $req=getRequired($eid);
    $vool=TRUE;
    $checkQ="SELECT COUNT(*) FROM leave_accept WHERE fldLeaveID='$lid' AND fldAccept=1";
    $checkStmt=$conn->query($checkQ);
    $checkCount=$checkStmt->fetchColumn();
    if($checkCount<$req){
        $vool=FALSE;
    }
    return $vool;

}
function getRequired($empid){
    GLOBAL $connkdt;
    #region temporary condition
    $role="0";
    $roleQ="SELECT fldRole FROM formspic WHERE fldEmployeeNum='$empid'";
    $roleStmt=$connkdt->query($roleQ);
    if($roleStmt->rowCount()>0){
        $role=$roleStmt->fetchColumn();
    }
    $nonP3=['ENV','CEM','ETCL','MIL','MPM'];
    if(in_array($empGroup,$nonP3)){
        $mgaOne=["1","2","3","4"];
    }
    else{
        $mgaOne=["2","3","4"];
    }
    $required=2;
    if(in_array($role,$mgaOne)){
        $required=1;
    }
    return $required;
    #endregion
    #region revert original
    // $role="0";
    // $roleQ="SELECT fldRole FROM formspic WHERE fldEmployeeNum='$empid'";
    // $roleStmt=$connkdt->query($roleQ);
    // if($roleStmt->rowCount()>0){
    //     $role=$roleStmt->fetchColumn();
    // }
    // $mgaOne=["2","3","4"];
    // $required=2;
    // if(in_array($role,$mgaOne)){
    //     $required=1;
    // }
    // return $required;
    #endregion
}
#endregion
echo $output;
?>