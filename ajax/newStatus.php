<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables
$empId = $_REQUEST['empId'];
$stat = $_REQUEST['stat'];
$sid = $_REQUEST['sid'];
$rejectReason = $_REQUEST['rejectReason'];
// $empRole=$_REQUEST['empRole'];
if($stat=="1"){
    $rejectReason==NULL;
}
// $leaveQ="SELECT l_eid FROM leave_info WHERE l_id='$sid'";
// $leaveStmt=$conn->query($leaveQ);
// $l_eid=$leaveStmt->fetchColumn();
// $groupQ="SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum='$l_eid'";
// $groupStmt=$conn->query($l_eid);
// $group=$groupStmt->fetchColumn();
// $sameRoleList="(";
// $sameRoleQ="SELECT * FROM formspic WHERE fldGroups LIKE '%$group%' AND fldRole='$empRole' AND fldEmployeeNum<>'$empId'";
// $sameRoleStmt=$conn->query($sameRoleQ);
// $sameRoleArr=$sameRoleStmt->fetchAll();
// foreach($sameRoleArr AS $sr){
//     $sameRoleList.="'".$sr['fldEmployeeNum']."',";
// }
// $sameRoleList=rtrim($sameRoleList,",");
// $sameRoleList.=")";
$insertQ="INSERT INTO leave_accept(fldLeaveID,fldEmployeeNum,fldAccept,fldRemarks) VALUES(:l_id,:l_empNum,:l_accept,:l_remarks)";
$insertStmt=$conn->prepare($insertQ);
$modifyQ="UPDATE leave_accept SET fldAccept=:l_accept,fldRemarks=:l_remarks WHERE fldLeaveID='$sid' AND fldEmployeeNum='$empId'";
$modifyStmt=$conn->prepare($modifyQ);
#endregion

#region main
$statusQ="SELECT * FROM leave_accept WHERE fldLeaveID='$sid' AND fldEmployeeNum='$empId'";
$statusStmt=$conn->query($statusQ);
if($statusStmt->rowCount()>0){
    $modifyStmt->execute([":l_accept"=>$stat,":l_remarks"=>$rejectReason]);
}
else{
    $insertStmt->execute([":l_id"=>$sid,":l_empNum"=>$empId,":l_accept"=>$stat,":l_remarks"=>$rejectReason]);
}
#endregion

#region function
// function checkSamePIC(){
//     GLOBAL $conn;
//     $vool=FALSE;
//     $leaveQ="SELECT * FROM leave_accept WHERE fldLeaveID='$sid' AND fldEmployeeNum IN $sameRoleList";
//     $leaveStmt=$conn->query($leaveQ);
//     if($leaveStmt->rowCount()>0){
//         $vool=TRUE;
//     }
//     return $vool;
// }
#endregion
?>