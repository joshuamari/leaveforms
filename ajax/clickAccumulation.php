<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables
$dt=date('Y-m-d');
#endregion

#region main
$clickQ="SELECT fldClick FROM leave_click";
$clickStmt=$conn->query($clickQ);
if($clickStmt->rowCount()>0){
    $updateQ="UPDATE leave_click SET fldClick='1',fldLog='$dt' WHERE fldID='1'";
    $updateStmt=$conn->query($updateQ);
}
else{
    $insertQ="INSERT INTO leave_click(fldClick,fldLog) VALUES('1','$dt')";
    $insertStmt=$conn->query($insertQ);
}
#endregion

#region function

#endregion
// echo $click;
?>