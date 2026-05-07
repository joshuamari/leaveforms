<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables
$eNum = '';
if (isset($_REQUEST['eNum'])) {
    $eNum = $_REQUEST['eNum'];
}
$empRole = '';
if (isset($_REQUEST['empRole'])) {
    $empRole = $_REQUEST['empRole'];
}
$viewStatement = "";
$viewMode = "0";
if (isset($_REQUEST['viewMode'])) {
    $viewMode = $_REQUEST['viewMode'];
}
if (!in_array($eNum, $allAccess)) {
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
    } else {
        $mgaEmpQ = "SELECT * FROM emp_prof WHERE fldEmployeeNum NOT IN (SELECT fldEmployeeNum FROM formspic WHERE fldRole>'$empRole') AND fldGroup IN $myGroups";
        $mgaEmpStmt = $connkdt->query($mgaEmpQ);
        $mgaEmpArr = $mgaEmpStmt->fetchAll();
        foreach ($mgaEmpArr as $mgaEmp) {
            $dbList .= "'" . $mgaEmp['fldEmployeeNum'] . "',";
        }
    }
    $dbList = rtrim($dbList, ",");
    $dbList .= ")";
    // if($viewMode=="0"){
    $viewStatement = "AND l_eid IN $dbList";
    // }
}

$output = "";
$today = date('Y-m-d');
#endregion

#region main
$leaves = 0;
$lQ = "SELECT * FROM leave_info WHERE (DATE(NOW()) between l_sdate and l_edate) AND l_eid<>'$eNum' $viewStatement";
$leaveStmt = $conn->query($lQ);
$arrLeave = $leaveStmt->fetchAll();
if (count($arrLeave) > 0) {
    foreach ($arrLeave as $leav) {
        $l_id = $leav['l_id'];
        $l_eid = $leav['l_eid'];
        $lstat = $leav['l_status'];
        $reason = $leav['l_reason'];
        $l_dtype = $leav['l_dtype'];
        $hd = "";
        if ($l_dtype != "0") {
            $hd = "(Half Day $l_dtype)";
        }
        $groupNiyaQ = "SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum='$l_eid'";
        $groupNiyaStmt = $connkdt->query($groupNiyaQ);
        $groupNiya = $groupNiyaStmt->fetchColumn();
        $grpQ = "SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum=$l_eid";
        $grpStmt = $connkdt->query($grpQ);
        $fldGrp = $grpStmt->fetchAll();
        foreach ($fldGrp as $maingrp) {
            $groupniya = $maingrp['fldGroup'];
        }
        if (checkDeny($l_id, $l_eid)) {
            continue;
        }
        $sdate = strtotime($leav['l_sdate']);
        $edate = strtotime($leav['l_edate']);
        $tDay = date("Y-m-d");
        $l_ename = $leav['l_ename'];
        $l_type = $leav['l_type'];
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
        $reason = stringify($reason);
        $output .= "<tr title='Reason: $reason'>
                <td class='col-1'>
                    <div class='imgBx'><img src='images/user.png'></div>
                </td>
                <td class='col-11 text-start info'>
                    <h4>" . $l_ename . "<br><span>" . $groupniya . " - " . $l_type . $hd . "</span></h4>
                </td>
                </tr>";
        // $output.=<<<EOT
        // <tr title=Reason: $reason>
        // <td class='col-1'>
        //     <div class='imgBx'><img src='images/user.png'></div>
        // </td>
        // <td class='col-11 text-start info'>
        //     <h4> $l_ename <br><span> $groupniya  -  $l_type $hd</span></h4>
        // </td>
        // </tr>
        // EOT;
        $leaves++;
    }
}
if ($leaves == 0) {
    $output = "<tr>
            <td class='justify-content-center text-center'>
            <i class='bx bx-happy' style='font-size:50px;  '></i>
            <p class='fw-700'>No one's on leave today.</p>
                                </td>
        </tr>";
}
#endregion

#region function
function checkDeny($lid, $eid)
{
    global $conn;
    $req = getRequired($eid);
    $vool = TRUE;
    $checkQ = "SELECT COUNT(*) FROM leave_accept WHERE fldLeaveID='$lid' AND fldAccept=0";
    $checkStmt = $conn->query($checkQ);
    $checkCount = $checkStmt->fetchColumn();
    if ($checkCount < $req) {
        $vool = FALSE;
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
function stringify($string)
{
    $stringRet = $string;
    if (strpos($string, "'")) {
        $stringRet = str_replace("'", "&apos;", $string);
    } else if (strpos($string, '"')) {
        $stringRet = str_replace("'", "&quot;", $string);
    }
    return $stringRet;
}
#endregion
echo $output;
