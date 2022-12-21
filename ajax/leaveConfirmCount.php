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
$output = 0;

#endregion
#region Query Count
$countQuery = "SELECT * FROM leave_info $statusStatement";
$countStmt=$conn->query($countQuery);
$countArr=$countStmt->fetchAll();
foreach($countArr AS $cnts){
    if(substr_count($cnts['l_status'],"1_")<2){
        continue;
    }
    $output++;
}
#endregion
echo $output;
?>