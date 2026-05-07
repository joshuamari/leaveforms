<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion
#region initialize variables
$card = 'all';
if (isset($_REQUEST['card'])) {
    $card = $_REQUEST['card'];
}
$statusStatement = '';
switch ($card) {
    case "pending":
        $statusStatement = " AND l_remarks IS NULL";
        break;
    case "accepted":
        $statusStatement = " AND l_remarks=1";
        break;
    case "rejected":
        $statusStatement = " AND l_remarks<>1";
        break;
}
$eNum = '';
if (isset($_REQUEST['eNum'])) {
    $eNum = $_REQUEST['eNum'];
}
$datefilter = '';
$firstDay = date("Y-m-01");
$lastDay = date("Y-m-16");
$dateF = $firstDay;
if (!empty($_POST['dateF'])) {
    $dateF = $_REQUEST['dateF'];
}
$firstDay = date("Y-m-01", strtotime($dateF));
$lastDay = date("Y-m-16", strtotime($dateF));
$cOff = "First Half";
if (isset($_REQUEST['cOff'])) {
    $cOff = $_REQUEST['cOff'];
}
switch ($cOff) {
    case "First Half":
        $firstDay = date("Y-m-01", strtotime($dateF));
        $lastDay = date("Y-m-16", strtotime($dateF));
        break;
    case "Second Half":
        $lastDay = date('Y-m-d', strtotime($firstDay . '+ 1 month'));
        $firstDay = date("Y-m-16", strtotime($dateF));
        break;
    default:
        $lastDay = date('Y-m-d', strtotime($firstDay . '+ 1 month'));
        break;
}
$datefilter = " AND l_edate >= '$firstDay' AND l_sdate<'$lastDay'";
// $datefilter = "AND l_sdate LIKE '%$dateF%'";
$sort = '';
if (isset($_REQUEST['sort'])) {
    $sort = $_REQUEST['sort'];
}
$sortdate = 'DESC';
if ($sort == 1) {
    $sortdate = 'ASC';
}
$leave = '';
$leaveStmt = '';
if (isset($_REQUEST['leave'])) {
    $leave = $_REQUEST['leave'];
    if ($leave != 'all') {
        $leaveStmt = "AND l_type='$leave'";
    }
}
$search = '';
if (isset($_REQUEST['search'])) {
    $search = $_REQUEST['search'];
}
$today = date('Y-m-d');
$output = '';
$counts = "0";
#endregion

#region main
$insertQuery = "SELECT * FROM leave_info WHERE DATE(l_sdate)<=DATE(NOW()) AND l_ename LIKE :search $leaveStmt $statusStatement $datefilter
    ORDER BY l_file $sortdate ";
$insertStmt = $conn->prepare($insertQuery);
$insertStmt->execute([':search' => '%' . $search . '%']);
$arr = $insertStmt->fetchAll();
// echo $insertQuery;
// die();
// echo $insertStmt->rowCount();
if ($insertStmt->rowCount() > 0) {
$countmoto=0;
    foreach ($arr as $entries) {
        $l_id = $entries['l_id'];
        $leid = $entries['l_eid'];
        $l_ename = $entries['l_ename'];
        $l_type = $entries['l_type'];
        $l_file = $entries['l_file'];
        $l_sdate = $entries['l_sdate'];
        $l_status = $entries['l_status'];
        $l_remarks = $entries['l_remarks'];
        // echo substr_count($l_status,"1_")." COUNT ";
        $groupNiyaQ = "SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum='$leid'";
        $groupNiyaStmt = $connkdt->query($groupNiyaQ);
        $groupNiya = $groupNiyaStmt->fetchColumn();
        if (!checkApprove($l_id, $leid)) {
            // $countmoto++;
            echo "$l_id, ";
            continue;
        }

        $status = "<span class='badge bg-warning'>Pending</span>";
        if (!empty($l_remarks)) {
            if ($l_remarks != "1") {
                $status = "<span class='badge bg-danger'>Rejected</span>";
            } else {
                $status = "<span class='badge bg-success'>Accepted</span>";
            }
        }


        $disableAccept = '';
        $disableReject = '';

        if (strpos($status, "Accepted") > -1) {
            $disableAccept = 'disabled';
        }
        if (strpos($status, "Rejected") > -1) {
            $disableReject = 'disabled';
        }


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
        if ($l_type == 'sleave') {
            $l_type = 'Sick Leave';
        }
        if ($l_type == 'ptbleave') {
            $l_type = 'PTB Leave';
        }
        if ($l_type == 'lleave') {
            $l_type = 'Long Leave';
        }

        $output .= "<tr><td>" . $l_ename . "</td><td>" . $l_type . "</td><td>" . $l_file . "</td>
                <td>" . $l_sdate . "</td><td>" . $status . "</td>
                <td><button type='button' class='view-btn   col-3' data-bs-toggle='modal'data-bs-target='#viewModal' data-sid=" . $l_id . ">
                <i class='fa fa-eye' data-bs-toggle='tooltip' data-bs-placement='bottom' title='View'></i></button>
                <button type='button' class='accept-btn  col-3' data-bs-toggle='modal' data-bs-target='#acceptModal' data-sid=" . $l_id . " $disableAccept>
                <i class='bx bxs-like' data-bs-toggle='tooltip' data-bs-placement='bottom' title='Accept'></i>
                </button>
                <button type='button' class='rjct-btn col-3' data-bs-toggle='modal' data-bs-target='#rejectModal' data-sid=" . $l_id . " $disableReject>
                <i class='fa fa-ban' data-bs-toggle='tooltip' data-bs-placement='bottom' title='Reject'></i>
                </button></td>
                
                </tr>";
        $counts++;
    }
}
if ($counts < 1) {
    $output = "<tr class='.text-uppercase'><td colspan='12' class='p-5'><h4>No data found</h4></td></tr>";
}
// echo $countmoto;
die();
echo $output;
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
