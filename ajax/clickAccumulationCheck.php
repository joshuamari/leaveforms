<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables
$output=array();
#endregion

#region main
$clickQ="SELECT * FROM leave_click";
$clickStmt=$conn->query($clickQ);
if($clickStmt->rowCount()>0){
    $clickArr=$clickStmt->fetchAll();
    foreach($clickArr AS $clck){
        $output+=["clickVal"=>$clck['fldClick']];
        $output+=["clickLog"=>$clck['fldLog']];
    }
}
#endregion

#region function

#endregion
echo json_encode($output);
?>