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
#endregion

#region main
$confirmQ="UPDATE leave_info SET l_remarks=:remarks WHERE l_id=:leaveID";
$confirmStmt=$conn->prepare($confirmQ);
$confirmStmt->execute([":remarks"=>$remarks,":leaveID"=>$leaveID]);
#endregion