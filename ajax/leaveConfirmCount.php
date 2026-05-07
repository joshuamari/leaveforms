<?php
#region Database Connection
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Initialize Variable
$top = $_REQUEST['top'];
$statusStatement = '';
switch ($top) {
    case "1":
        $statusStatement = "AND l_remarks='1'";
        break;
    case "0":
        $statusStatement = "AND l_remarks<>'1'";
        break;
    case "2":
        $statusStatement = "AND l_remarks IS NULL";
        break;
}
$output = 0;

#endregion
#region Query Count
$countQuery = "SELECT * FROM leave_info WHERE DATE(l_sdate)<=DATE(NOW()) $statusStatement ORDER BY l_id";
$countStmt = $conn->query($countQuery);
$countArr = $countStmt->fetchAll();
foreach ($countArr as $cnts) {
    $l_id = $cnts['l_id'];
    $leid = $cnts['l_eid'];
    $stat = $cnts['l_status'];
    $groupNiyaQ = "SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum='$leid'";
    $groupNiyaStmt = $connkdt->query($groupNiyaQ);
    $groupNiya = $groupNiyaStmt->fetchColumn();
    // if(substr_count($cnts['l_status'],"1_")<2){
    //     continue;
    // }
    if (!checkApprove($l_id, $leid)) {
        continue;
    }
    // echo "$l_id,";
    $output++;
}
#endregion

#region function
function checkApprove($lid, $eid)
{
    global $conn;
    $req = getRequired($eid);
    $vool = TRUE;
    $checkQ = "SELECT COUNT(*) FROM leave_accept WHERE fldLeaveID='$lid' AND fldAccept=1";
    $checkStmt = $conn->query($checkQ);
    $checkCount = $checkStmt->fetchColumn();
    if ($checkCount < $req) {
        $vool = FALSE;
    }
    $confQ = "SELECT l_remarks FROM leave_info WHERE l_id='$lid'";
    $confStmt = $conn->query($confQ);
    $conf = $confStmt->fetchColumn();
    if ($conf == 1) {
        $vool = TRUE;
    }

    return $vool;
}
function getRequired($empid)
{
    global $connkdt;
    #region temporary condition
    $grpQ = "SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum='$empid'";
    $grpStmt = $connkdt->query($grpQ);
    $grp = $grpStmt->fetchColumn();
    $role = "0";
    $roleQ = "SELECT fldRole FROM formspic WHERE fldEmployeeNum='$empid'";
    $roleStmt = $connkdt->query($roleQ);
    if ($roleStmt->rowCount() > 0) {
        $role = $roleStmt->fetchColumn();
    }
    // Special rule: KRM only requires P3 approval
    if ($grp == 'KRM') {
        return 1;
    }
    #region old array
    // $nonP3=['ENV','CEM','ETCL','MIL','MPM'];
    // $nonP2=['ACT','ADM','CIV','CRY','PIP','TEG'];
    #endregion
    #region dm sir brix
    // $nonP3 = [];
    // $nonP2 = ['ACT', 'ADM', 'CIV', 'CRY', 'CHE', 'EE', 'PIP'];
    #endregion
    #region may 2024 new org
    $nonP3 = [];
    $nonP2 = ['ACT', 'ADM', 'CIV', 'CRY', 'CHE', 'EE', 'PIP', 'CEM', 'DXT', 'ETCL', 'MPM', 'MIL'];
    #endregion
    if (in_array($grp, $nonP3) || in_array($grp, $nonP2)) {
        $mgaOne = ["1", "2", "3", "4"];
    } else {
        $mgaOne = ["2", "3", "4"];
    }
    $required = 2;
    if (in_array($role, $mgaOne)) {
        $required = 1;
    }
    return $required;
    #endregion
    #region revert original
    // $role="0";
    // $roleQ="SELECT fldRole FROM formspic WHERE fldEmployeeNum='$empid'";
    // $roleStmt=$connkdt->query($roleQ);
    // if($roleStmt->rowCount()>0){
    //     $role=$roleStmt->fetchColumn();
    // }
    // $mgaOne=["2","3","4"];
    // $required=2;
    // if(in_array($role,$mgaOne)){
    //     $required=1;
    // }
    // return $required;
    #endregion
}
#endregion
echo $output;
