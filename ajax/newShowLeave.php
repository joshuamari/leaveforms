<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables
$datefil = '';
$dFilter = "";
if (!empty($_POST['datefil'])) {
    $datefil = $_POST['datefil'];
    $dFilter = " AND l_sdate LIKE '%$datefil%'";
}
$sort = '';
if (isset($_REQUEST['sort'])) {
    $sort = $_REQUEST['sort'];
}
$eid = '';
if (isset($_REQUEST['eid'])) {
    $eid = $_REQUEST['eid'];
}
$empGroup = '';
if (isset($_REQUEST['empGroup'])) {
    $empGroup = $_REQUEST['empGroup'];
}
$empRole = '';
if (isset($_REQUEST['empRole'])) {
    $empRole = $_REQUEST['empRole'];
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
$sortdate = 'DESC';
if ($sort == 1) {
    $sortdate = 'ASC';
}
#endregion

#region main
$insertQuery = "SELECT * FROM leave_info WHERE l_eid=:eid $leaveStmt $dFilter ORDER BY l_file $sortdate";
$insertStmt = $conn->prepare($insertQuery);
$insertStmt->execute([':eid' => $eid]);

if ($insertStmt->rowCount() > 0) {
    while ($rowShow = $insertStmt->fetch()) {
        $l_id = $rowShow['l_id'];
        $l_type = $rowShow['l_type'];
        $l_sdate = $rowShow['l_sdate'];
        $l_edate = $rowShow['l_edate'];
        $l_dtype = $rowShow['l_dtype'];
        $l_duration = $rowShow['l_duration'];
        $duration = getDuration($l_sdate, $l_edate);
        if ($l_dtype != '0') {
            $duration = "0.5($l_dtype)";
        }
        $l_reason = $rowShow['l_reason'];
        $todate = $rowShow['l_file'];
        $l_remarks = $rowShow['l_remarks'];

        if ($l_remarks == NULL) {
            $l_remarks = "Waiting for Confirmation";
        } else if ($l_remarks == 1) {
            $l_remarks = "Confirmed";
        } else {
            $l_remarks = "Cancelled: " . $l_remarks;
        }
        $status = "";



        if ($l_type == 'vleave') {
            $l_type = 'Vacation Leave';
        } elseif ($l_type == 'sleave') {
            $l_type = 'Sick Leave';
        } elseif ($l_type == 'eleave') {
            $l_type = 'Emergency Leave';
        } elseif ($l_type == 'mleave') {
            $l_type = 'Maternity Leave';
        } elseif ($l_type == 'pleave') {
            $l_type = 'Paternity Leave';
        } elseif ($l_type == 'ptbleave') {
            $l_type = 'PTB Leave';
        } elseif ($l_type == 'lleave') {
            $l_type = 'Long Leave';
        }
        $status = "";
        checkStatus($l_id);
        // if(!empty($l_status)){
        //     if(substr_count($l_status,"1_")>=2 || strpos($l_status,"1_$approvers")){
        //         $status ="<span class='badge bg-success' data-sid='$l_id'>Accepted</span>";
        //         if(strpos($l_status,"0_$approvers")){
        //         $status = "<span class='badge bg-danger' data-sid='$l_id'>Rejected</span>";
        //         } 
        //     }   
        //     if(substr_count($l_status,"0_")>2){
        //         $status = "<span class='badge bg-danger' data-sid='$l_id'>Rejected</span>";
        //     } 
        // }

        // if($l_duration == 0.5){
        //     $output .= "<tr><td>" . $l_type . "</td><td>". $todate ."</td><td>" . $l_duration . "- AM/PM</td><td>" . $l_sdate . "</td><td>" . $l_edate . "</td><td>" . $l_reason . "</td>
        // <td>".$status."</td><td>".$l_remarks."</td>
        // </tr>";
        // }
        // else{
        //     $output .= "<tr><td>" . $l_type . "</td><td>". $todate ."</td><td>" . $l_duration . "</td><td>" . $l_sdate . "</td><td>" . $l_edate . "</td><td>" . $l_reason . "</td>
        // <td>".$status."</td><td>".$l_remarks."</td>
        // </tr>";
        // }
        if (strpos($status, 'Rejected') !== FALSE) {
            $l_remarks = "Rejected by leaders";
        }
        if (strpos($status, 'Pending') !== FALSE) {
            $l_remarks = "Waiting for confirmation";
        }
        $output .= "<tr><td>" . $l_type . "</td><td>" . $todate . "</td><td>" . $duration . "</td><td>" . $l_sdate . "</td><td>" . $l_edate . "</td><td>" . $l_reason . "</td>
        <td>" . $status . "</td><td>" . $l_remarks . "</td>
        </tr>";

        // $output .= "<tr><td>" . $l_type . "</td><td>". $todate ."</td><td>" . $l_duration . "</td><td>" . $l_sdate . "</td><td>" . $l_edate . "</td><td>" . $l_reason . "</td>
        // <td>".$status."</td><td>".$l_remarks."</td>
        // </tr>";
    }
} else {
    $output = "<tr class='.text-uppercase'><td colspan='12' class='p-5'><h4>No data found</h4></td></tr>";
}
#endregion

#region function
function checkStatus($lid)
{
    global $status;
    global $conn;
    global $eid;
    $status = "<span class='badge bg-warning' data-sid='$lid'>Pending</span>";
    $accpt = 0;
    $deny = 0;
    $req = getRequired();
    $accptQ = "SELECT * FROM leave_accept WHERE fldLeaveID='$lid'";
    $accptStmt = $conn->query($accptQ);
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
        $status = "<span class='badge bg-danger' data-sid='$lid'>Rejected</span>";
    }
    if ($accpt >= $req) {
        $status = "<span class='badge bg-success' data-sid='$lid'>Accepted</span>";
    }
    $confQ = "SELECT l_remarks FROM leave_info WHERE l_id='$lid'";
    $confStmt = $conn->query($confQ);
    $conf = $confStmt->fetchColumn();
    if ($conf == 1) {
        $status = "<span class='badge bg-success' data-sid='$lid'>Accepted</span>";
    }
}
function getRequired()
{
    global $empRole;
    global $empGroup;
    // Special rule: KRM only requires P3 approval
    if ($empGroup == 'KRM') {
        return 1;
    }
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
    if (in_array($empGroup, $nonP3) || in_array($empGroup, $nonP2)) {
        $mgaOne = ["1", "2", "3", "4"];
    } else {
        $mgaOne = ["2", "3", "4"];
    }
    $required = 2;
    if (in_array($empRole, $mgaOne)) {
        $required = 1;
    }
    #endregion
    #region revert original
    // $mgaOne=["2","3","4"];
    // $required=2;
    // if(in_array($empRole,$mgaOne)){
    //     $required=1;
    // }
    #endregion
    return $required;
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
