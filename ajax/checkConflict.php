<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables
$empNum = $_POST['empNum'];
$sDate = $_POST['sDate'];
$eDate = $_POST['eDate'];
$empRole = '';
$roleQ = "SELECT fldRole FROM formspic WHERE fldEmployeeNum='$empNum'";
$roleStmt = $connkdt->query($roleQ);
if ($roleStmt->rowCount() > 0) {
    $empRole = $roleStmt->fetchColumn();
}
// $empNum="488";
// $sDate="2023-01-16";
// $eDate="2023-05-15";
$sDay = $sDate;
$conflict = 0;
#endregion

#region main
while ($sDay <= $eDate) {
    $conflictQ = "SELECT l_id FROM `leave_info` WHERE l_eid='$empNum' AND (l_sdate<='$sDay' AND l_edate>='$sDay') AND (l_remarks IS NULL OR l_remarks=1)";
    $conflictStmt = $conn->query($conflictQ);
    if ($conflictStmt->rowCount() > 0) {
        $l_id = $conflictStmt->fetchColumn();
        if (!checkReject($l_id)) {
            $conflict = "There is a conflict on your application. Please check your booked leaves";
            break;
        }
    }
    $sDay = date('Y-m-d', strtotime($sDay . "+1 day"));
}
#endregion

#region function
function checkReject($lid)
{
    global $status;
    global $conn;
    $vool = FALSE;
    $accpt = 0;
    $deny = 0;
    $req = getRequired();
    $accptQ = "SELECT * FROM leave_accept WHERE fldLeaveID='$lid'";
    $accptStmt = $conn->query($accptQ);
    if ($accptStmt->rowCount() > 0) {
        $arr = $accptStmt->fetchAll();
        foreach ($arr as $linfo) {
            $stat = $linfo['fldAccept'];
            switch ($stat) {
                case "0":
                    $deny++;
                    break;
                case "1":
                    $accpt++;
                    break;
            }
        }
        if ($deny >= $req) {
            $vool = TRUE;
        }
        if ($accpt >= $req) {
            $vool = FALSE;
        }
    }

    return $vool;
}
function getRequired()
{
    global $empRole;
    global $empNum;
    global $connkdt;
    #region temporary condition
    $grpQ = "SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum='$empNum'";
    $grpStmt = $connkdt->query($grpQ);
    $grp = $grpStmt->fetchColumn();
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
    if (in_array($empRole, $mgaOne)) {
        $required = 1;
    }
    return $required;
    #endregion
    #region revert original
    // $mgaOne=["2","3","4"];
    // $required=2;
    // if(in_array($empRole,$mgaOne)){
    //     $required=1;
    // }
    // return $required;
    #endregion
}
#endregion
echo $conflict;
