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
$rejectReason==NULL;
if(isset($_REQUEST['rejectReason'])){
    $rejectReason = $_REQUEST['rejectReason'];
}
if($stat=="1"){
    $rejectReason==NULL;
}
$tStamp=date("Y-m-d H:i:s");
$insertQ="INSERT INTO leave_accept(fldLeaveID,fldEmployeeNum,fldAccept,fldRemarks,fldTime) VALUES(:l_id,:l_empNum,:l_accept,:l_remarks,:tStamp)";
$insertStmt=$conn->prepare($insertQ);
$modifyQ="UPDATE leave_accept SET fldAccept=:l_accept,fldRemarks=:l_remarks,fldTime=:tStamp WHERE fldLeaveID='$sid' AND fldEmployeeNum='$empId'";
$modifyStmt=$conn->prepare($modifyQ);
#endregion

#region main
$statusQ="SELECT * FROM leave_accept WHERE fldLeaveID='$sid' AND fldEmployeeNum='$empId'";
$statusStmt=$conn->query($statusQ);
if($statusStmt->rowCount()>0){
    $modifyStmt->execute([":l_accept"=>$stat,":l_remarks"=>$rejectReason,":tStamp"=>$tStamp]);
}
else{
    $insertStmt->execute([":l_id"=>$sid,":l_empNum"=>$empId,":l_accept"=>$stat,":l_remarks"=>$rejectReason,":tStamp"=>$tStamp]);
}
if($stat=="0"){
    $idQ="SELECT * FROM leave_info WHERE l_id='$sid'";
    $idStmt=$conn->query($idQ);
    $lArr=$idStmt->fetchAll();
    foreach($lArr AS $linfo){
        $l_eid=$linfo['l_eid'];
        $l_file=$linfo['l_file'];
        $remarks=$rejectReason;
    }
    $picQ="SELECT fldSurname FROM emp_prof WHERE fldEmployeeNum='$empId'";
    $picStmt=$connkdt->query($picQ);
    $picSN=$picStmt->fetchColumn();
    include "denyNotif.php";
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