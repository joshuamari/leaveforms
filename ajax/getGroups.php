<?php
#region Require Database Connections
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables
$mode = $_POST['mode'];
$empNum = $_POST['empNum'];
$eGroup = getMyGroup($empNum);
$output = '';
if (isAllGroups($empNum)) {
    $output = "<option value=''>ALL</option>";
}

$myGroups = array();
if ($empNum != $kdtAdmin) {
    $groupsQ = "SELECT * FROM formspic WHERE fldEmployeeNum='$empNum'";
    $groupsStmt = $connkdt->query($groupsQ);
    if ($groupsStmt->rowCount() > 0) {
        $gArr = $groupsStmt->fetchAll();
        foreach ($gArr as $gInfo) {
            $ug = unserialize($gInfo['fldGroups']);
            $myGroups = $ug;
        }
    } else {
        array_push($myGroups, $eGroup);
    }
}
#endregion

#region main

$groupsQuery = "SELECT * FROM kdtbu WHERE fldDepartment<>'' AND fldBU NOT IN ('SHI','DXT','INT') ORDER BY fldBU";
$groupsStmt = $connkdt->query($groupsQuery);
while ($rowgrp = $groupsStmt->fetch()) {
    $grp = $rowgrp['fldBU'];
    if (!isAllGroups($empNum)) {
        if (!in_array($grp, $myGroups)) {
            continue;
        }
    }
    $output .= '<option>' . $rowgrp['fldBU'] . '</option>';
}
#endregion

#region function
function getMyGroup($enum)
{
    global $connkdt;
    $mg = NULL;
    $mgQ = "SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum = :enum";
    $mgStmt = $connkdt->prepare($mgQ);
    $mgStmt->execute([":enum" => $enum]);
    if ($mgStmt->rowCount() > 0) {
        $mg = $mgStmt->fetchColumn();
    }
    return $mg;
}
function isAllGroups($enum)
{
    global $connkdt;
    global $kdtPresident;
    $pID = 22;
    if ($enum == $kdtPresident) {
        return TRUE;
    } else {
        $accessQ = "SELECT COUNT(*) FROM `user_permissions` WHERE `fldEmployeeNum` = :empNum AND `permission_id` =:pID;";
        $accessStmt = $connkdt->prepare($accessQ);
        $accessStmt->execute([":empNum" => $enum, ":pID" => $pID]);
        $ac = $accessStmt->fetchColumn();
        if ($ac) {
            return TRUE;
        }
    }

    return FALSE;
}
#endregion
echo $output;
