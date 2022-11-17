<?php
#region Database Connection
require_once '../Includes/formsdb.php';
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
$output = "";

#endregion
#region Query Count
$countQuery = "SELECT COUNT(*) FROM leave_info $statusStatement";
$countStmt=$conn->query($countQuery);
$output = $countStmt->fetchColumn();
#endregion
echo $output;
?>