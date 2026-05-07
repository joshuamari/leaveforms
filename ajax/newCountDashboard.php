<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Set Timezone
date_default_timezone_set('Asia/Manila');
#endregion
#region Initizalize Variables
$eNum = '';
if (isset($_REQUEST['eNum'])) {
    $eNum = $_REQUEST['eNum'];
}
$dateF = date("Y-m");
$datefilter = '';
if (!empty($_REQUEST['dateF'])) {
    $dateF = $_REQUEST['dateF'];
}
$datefilter = "AND l_sdate LIKE '%$dateF%'";
$top = $_REQUEST['top'];
$empRole = '';
if (isset($_REQUEST['empRole'])) {
    $empRole = $_REQUEST['empRole'];
}
$groupsKo = array();
$myGroups = "(";
$myGroupsQ = "SELECT fldGroups FROM formspic WHERE fldEmployeeNum='$eNum'";
$myGroupsStmt = $connkdt->query($myGroupsQ);
if ($myGroupsStmt->rowCount() > 0) {
    $myGroupsSerial = $myGroupsStmt->fetchColumn();
    $groupsKo = unserialize($myGroupsSerial);

    foreach ($groupsKo as $grps) {
        $myGroups .= "'" . $grps . "',";
    }
    $myGroups = rtrim($myGroups, ',');
    $myGroups .= ")";
}

$dbList = "(";
if ($eNum == $kdtPresident) {
    $mgaSMQ = "SELECT * FROM formspic WHERE fldRole=4";
    $mgaSMStmt = $connkdt->query($mgaSMQ);
    $arrMgaSM = $mgaSMStmt->fetchAll();
    foreach ($arrMgaSM as $mgaSM) {
        $dbList .= "'" . $mgaSM['fldEmployeeNum'] . "',";
    }
    $dbList .= "'20001',";
} else {
    $mgaEmpQ = "SELECT * FROM emp_prof WHERE fldEmployeeNum NOT IN (SELECT fldEmployeeNum FROM formspic WHERE fldRole>='$empRole') AND fldGroup IN $myGroups";
    $mgaEmpStmt = $connkdt->query($mgaEmpQ);
    $mgaEmpArr = $mgaEmpStmt->fetchAll();
    foreach ($mgaEmpArr as $mgaEmp) {
        $dbList .= "'" . $mgaEmp['fldEmployeeNum'] . "',";
    }
}
$dbList = rtrim($dbList, ",");
$dbList .= ")";

$output = "";
$today = date('Y-m-d');
#endregion
#region main dashboard
$entryCount = 0;
$insertQuery = "SELECT * FROM leave_info WHERE l_eid IN $dbList $datefilter AND (l_remarks IS NULL OR l_remarks!=1)";
$insertStmt = $conn->query($insertQuery);
$arr = $insertStmt->fetchAll();
if ($insertStmt->rowCount() > 0) {
    foreach ($arr as $entries) {
        $l_id = $entries['l_id'];
        $l_eid = $entries['l_eid'];
        $l_ename = $entries['l_ename'];
        $l_type = $entries['l_type'];
        $l_file = $entries['l_file'];
        $l_sdate = $entries['l_sdate'];
        // $l_status = $entries['l_status'];
        $l_duration = $entries['l_duration'];
        $status = "";
        $skip = FALSE;
        #region sameRoleChecking
        $groupQ = "SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum='$l_eid'";
        $groupStmt = $connkdt->query($groupQ);
        $group = $groupStmt->fetchColumn();
        $sameRoleList = "('$kdtPresident')";
        if ($eNum != $kdtPresident) {
            $roleStatement = "";
            checkTier($group);
            $sameRoleList = "(";
            $sameRoleQ = "SELECT * FROM formspic WHERE fldGroups LIKE '%$group%' $roleStatement";
            $sameRoleStmt = $connkdt->query($sameRoleQ);
            $sameRoleArr = $sameRoleStmt->fetchAll();
            foreach ($sameRoleArr as $sr) {
                $sameRoleList .= "'" . $sr['fldEmployeeNum'] . "',";
            }
            $sameRoleList = rtrim($sameRoleList, ",");
            $sameRoleList .= ")";
        }

        checkSamePIC($l_id, $sameRoleList, $top);
        if ($top != "3") {
            if ($skip) {
                continue;
            }
        }
        #endregion
        $entryCount++;
    }
}

#endregion
//P1 P2
//P3 P4
//P
#region function
function checkSamePIC($sid, $srl, $tp)
{
    global $conn;
    global $eNum;
    global $status;
    global $skip;
    $status = "<span class='badge bg-warning'>Pending</span>";
    $leaveQ = "SELECT * FROM leave_accept WHERE fldLeaveID='$sid' AND fldEmployeeNum IN $srl";
    $leaveStmt = $conn->query($leaveQ);
    if ($leaveStmt->rowCount() > 0) {
        $lArr = $leaveStmt->fetchAll();
        foreach ($lArr as $l_info) {
            $accpt = $l_info['fldAccept'];
            $empCheck = $l_info['fldEmployeeNum'];

            switch ($accpt) {
                case "0":
                    $status = "<span class='badge bg-danger'>Rejected</span>";
                    if ($empCheck != $eNum) {
                    }
                    if ($tp != "0") {
                        $skip = TRUE;
                    }
                    break;
                case "1":
                    $status = "<span class='badge bg-success'>Accepted</span>";
                    if ($empCheck != $eNum) {
                    }
                    if ($tp != "1") {
                        $skip = TRUE;
                    }
            }
            break;
        }
    } else {
        if ($tp != "2") {
            $skip = TRUE;
        }
    }
}
function checkTier($grp)
{
    global $connkdt;
    global $eNum;
    global $empRole;
    global $roleStatement;
    global $kdtPresident;
    // Special rule: KRM only requires P3 approval
    if ($grp == 'KRM') {
        $roleStatement = " AND fldRole='3'";
        return;
    }
    #region revert original
    // $roleStatement= " AND fldRole IN ('1','2')";
    //     if($eNum!=$kdtPresident){
    //         if($empRole>2){
    //             $roleStatement= " AND fldRole IN ('3','4')";
    //         }
    //     }
    #endregion
    #region temporary condition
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
        $roleStatement = " AND fldRole='1'";
        if ($eNum != $kdtPresident) {
            if ($empRole > 1) {
                $roleStatement = " AND fldRole IN ('2','3','4')";
            }
        }
    } else {
        $roleStatement = " AND fldRole IN ('1','2')";
        if ($eNum != $kdtPresident) {
            if ($empRole > 2) {
                $roleStatement = " AND fldRole IN ('3','4')";
            }
        }
    }
    #endregion
}
#endregion

echo $entryCount;
