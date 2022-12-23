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
    $leid=$cnts['l_eid'];
    $stat=$cnts['l_status'];
    $groupNiyaQ="SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum='$leid'";
    $groupNiyaStmt=$connkdt->query($groupNiyaQ);
    $groupNiya=$groupNiyaStmt->fetchColumn();
    // if(substr_count($cnts['l_status'],"1_")<2){
    //     continue;
    // }
    if(!checkApprove($groupNiya,$stat)){
        continue;
    }
    $output++;
}
#endregion

#region function
function checkApprove($grp,$stt){
    GLOBAL $connkdt;
    $vool=FALSE;
    $chkRoleQ="SELECT * FROM formspic WHERE fldRole>2 AND fldGroups LIKE '%$grp%'";
    $chkRoleStmt=$connkdt->query($chkRoleQ);
    $chkRoleArr=$chkRoleStmt->fetchAll();
    foreach($chkRoleArr AS $chks){
        $chkr=$chks['fldEmployeeNum'];
        if(substr_count($stt,"1_$chkr")>0){
            $vool=TRUE;
            break;
        }
    }
    return $vool;

}
#endregion
echo $output;
?>