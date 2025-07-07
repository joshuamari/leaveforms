<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Initialize Variables
$output = '<option value="" disabled selected>Select Employee</option>';
$empRole = '';
if (isset($_REQUEST['empRole'])) {
    $empRole = $_REQUEST['empRole'];
}
$empNum = '';
if (isset($_REQUEST['empNum'])) {
    $empNum = $_REQUEST['empNum'];
}
$groupsKo = array();
$myGroups = "(";
$myGroupsQ = "SELECT fldGroups FROM formspic WHERE fldEmployeeNum='$empNum'";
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
if ($empNum == $kdtPresident) {
    $mgaSMQ = "SELECT * FROM formspic WHERE fldRole=4";
    $mgaSMStmt = $connkdt->query($mgaSMQ);
    $arrMgaSM = $mgaSMStmt->fetchAll();
    foreach ($arrMgaSM as $mgaSM) {
        $dbList .= "'" . $mgaSM['fldEmployeeNum'] . "',";
    }
} else {
    $mgaEmpQ = "SELECT * FROM emp_prof WHERE fldEmployeeNum NOT IN (SELECT fldEmployeeNum FROM formspic WHERE fldRole>'$empRole') AND fldGroup IN $myGroups AND fldEmployeeNum!='$empNum' AND (fldResignDate IS NULL OR fldResignDate='0000-00-00' OR fldResignDate>CURDATE())";
    $mgaEmpStmt = $connkdt->query($mgaEmpQ);
    $mgaEmpArr = $mgaEmpStmt->fetchAll();
    foreach ($mgaEmpArr as $mgaEmp) {
        $dbList .= "'" . $mgaEmp['fldEmployeeNum'] . "',";
    }
}
$dbList = rtrim($dbList, ",");
$dbList .= ")";
#endregion
#region Query Members
$memQ = "SELECT * FROM emp_prof WHERE fldEmployeeNum IN $dbList ORDER BY fldEmployeeNum";
$memStmt = $connkdt->query($memQ);
$memArr = $memStmt->fetchAll();
foreach ($memArr as $mem) {
    $memberid = $mem['fldEmployeeNum'];
    $gender = $mem['fldGender'];
    $member = $mem['fldFirstname'] . " " . $mem['fldSurname'];
    $output .= "<option class='member' dataid='$memberid' gender='$gender'> $member </option>";
}

#endregion
echo $output;
