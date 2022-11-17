<?php
#region require Database Connetions
    require_once '../Includes/formsdb.php';
#endregion
#region initialize variables   
$leaveID= '';
if (isset($_REQUEST['sid'])) {
$leaveID = $_REQUEST['sid'];
}
$remarks= '';
if (isset($_REQUEST['remarks'])) {
$remarks = $_REQUEST['remarks'];
}
$duration=0;
$l_type="";
$durationQ="SELECT l_duration,l_type FROM leave_info WHERE l_id=:leaveID";
$durationStmt=$conn->prepare($durationQ);
$durationStmt->execute([":leaveID"=>$leaveID]);
$durArr=$durationStmt->fetchAll();
foreach($durArr AS $lDetails){
    $duration=$lDetails['l_duration'];
    $l_type=$lDetails['l_type'];
}

#endregion

#region main
$confirmQ="UPDATE leave_info SET l_remarks=:remarks WHERE l_id=:leaveID";
$confirmStmt=$conn->prepare($confirmQ);
$confirmStmt->execute([":remarks"=>$remarks,":leaveID"=>$leaveID]);

#endregion