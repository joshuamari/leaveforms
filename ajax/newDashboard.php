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
$card = 'all';
if (isset($_REQUEST['card'])) {
    $card = $_REQUEST['card'];
}
$sort1 = '';
if (isset($_REQUEST['sort1'])) {
    $sort1 = $_REQUEST['sort1'];
}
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

$search = '';
if (isset($_REQUEST['search'])) {
    $search = $_REQUEST['search'];
}
$leave = '';
$leaveStmt = '';
if (isset($_REQUEST['leave'])) {
    $leave = $_REQUEST['leave'];
    if ($leave != 'all') {
        $leaveStmt = "AND l_type='$leave'";
    }
}
$output = "";
$today = date('Y-m-d');
$sortdate1 = 'DESC';
if ($sort1 == 1) {
    $sortdate1 = 'ASC';
}
#endregion
#region main dashboard
$entryCount = 0;
$insertQuery = "SELECT * FROM leave_info WHERE l_ename LIKE :search $leaveStmt $datefilter AND l_eid IN $dbList AND (l_remarks IS NULL OR l_remarks!=1) ORDER BY l_sdate $sortdate1";
$insertStmt = $conn->prepare($insertQuery);
$insertStmt->execute([':search' => '%' . $search . '%']);
$arr = $insertStmt->fetchAll();
if ($insertStmt->rowCount() > 0) {
    foreach ($arr as $entries) {
        $l_id = $entries['l_id'];
        $l_eid = $entries['l_eid'];
        $l_ename = $entries['l_ename'];
        $l_type = $entries['l_type'];
        $l_file = $entries['l_file'];
        $l_sdate = $entries['l_sdate'];
        $l_edate = $entries['l_edate'];
        $l_dtype = $entries['l_dtype'];
        $l_duration = $entries['l_duration'];
        $l_remarks = $entries['l_remarks'];
        $duration = getDuration($l_sdate, $l_edate);
        if ($l_dtype != '0') {
            $duration = $l_duration . "($l_dtype)";
        }
        $status = "";
        $skip = FALSE;
        $disableAccept = "";
        $disableReject = "";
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

        checkSamePIC($l_id, $sameRoleList, $card);
        if ($l_remarks == 1) {
            // $disableAccept="disabled";
            $disableReject = "disabled";
        }
        if ($card != "all") {
            if ($skip) {
                continue;
            }
        }
        #endregion




        if ($l_type == 'vleave') {
            $l_type = 'Vacation Leave';
        }
        if ($l_type == 'sleave') {
            $l_type = 'Sick Leave';
        }
        if ($l_type == 'eleave') {
            $l_type = 'Emergency Leave';
        }
        if ($l_type == 'mleave') {
            $l_type = 'Maternity Leave';
        }
        if ($l_type == 'pleave') {
            $l_type = 'Paternity Leave';
        }
        if ($l_type == 'ptbleave') {
            $l_type = 'PTB Leave';
        }
        if ($l_type == 'lleave') {
            $l_type = 'Long Leave';
        }

        $output .= "<tr><td>" . $l_ename . "</td><td>" . $l_type . "</td><td>" . $l_file . "</td>
    <td>" . $l_sdate . "</td><td>" . $duration . "</td><td>" . $status . "</td>
    <td><button type='button' class='view-btn   col-3' data-bs-toggle='modal'data-bs-target='#viewModal' title='View' data-sid=" . $l_id . ">
    <i class='fa fa-eye'></i></button>
    <button type='button' class='accept-btn  col-3' data-bs-toggle='modal' data-bs-target='#acceptModal' title='Accept' data-sid=" . $l_id . " $disableAccept>
    <i class='bx bxs-like' ></i>
    </button>
    <button type='button' class='reject-btn col-3' data-bs-toggle='modal' data-bs-target='#rejectModalDashboard' title='Reject' data-sid=" . $l_id . " $disableReject>
    <i class='fa fa-ban'></i>
    </button></td>
    
    </tr>";
        $entryCount++;
    }
}
if ($entryCount < 1) {
    $output = "<tr class='.text-uppercase'><td colspan='12' class='p-5'><h4>No data found</h4></td></tr>";
}

#endregion
//P1 P2
//P3 P4
//P
#region function
function checkSamePIC($sid, $srl, $crd)
{
    global $conn;
    global $eNum;
    global $disableAccept;
    global $disableReject;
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
                    $disableReject = "disabled";
                    if ($crd != "rejected") {
                        $skip = TRUE;
                    }
                    break;
                case "1":
                    $status = "<span class='badge bg-success'>Accepted</span>";
                    $disableAccept = "disabled";
                    if ($crd != "accepted") {
                        $skip = TRUE;
                    }
                    break;
            }

            if ($empCheck != $eNum) {
                $disableReject = "disabled";
                $disableAccept = "disabled";
            }
        }
    } else {
        $disableReject = "";
        $disableAccept = "";
        if ($crd != "pending") {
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
function isWorkDay($selDate)
{
    global $connkdt;
    $isWorkday = TRUE;
    if (date('N', strtotime($selDate)) >= 6) {
        $isWorkday = FALSE;
    }
    $workDayQ = "SELECT fldHolidayType FROM kdtholiday WHERE fldDate=:selDate AND fldLocation='KDT'";
    $workDayStmt = $connkdt->prepare($workDayQ);
    $workDayStmt->execute([":selDate" => $selDate]);
    $workDayType = $workDayStmt->fetchColumn();
    if ($workDayStmt->rowCount() > 0) {
        if ($workDayType != "2") {
            $isWorkday = FALSE;
        } else {
            $isWorkday = TRUE;
        }
    }
    return $isWorkday;
}
function getDuration($sdate, $edate)
{
    $countDur = 0;
    if (!empty($sdate)) {
        while ($sdate <= $edate) {
            if (isWorkDay($sdate)) {
                $countDur++;
            }
            $sdate = date("Y-m-d", strtotime($sdate . "+1 day"));
        }
    }
    return $countDur;
}
#endregion

echo $output;
