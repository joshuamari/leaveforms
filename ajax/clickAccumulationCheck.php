<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables
$click=0;
#endregion

#region main
$clickQ="SELECT fldClick FROM leave_click";
$clickStmt=$conn->query($clickQ);
if($clickStmt->rowCount()>0){
    $click=$clickStmt->fetchColumn();
}
#endregion

#region function

#endregion
echo $click;
?>