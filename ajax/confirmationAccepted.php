<?php
#region require Database Connetions
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region initialize variables
$leaveID = '';
if (isset($_REQUEST['sid'])) {
    $leaveID = $_REQUEST['sid'];
}
$remarks = '';
if (isset($_REQUEST['remarks'])) {
    $remarks = $_REQUEST['remarks'];
}
$lwopCol = array("vleave", "sleave");
$duration = 0;
$l_type = "";
$durationQ = "SELECT * FROM leave_info WHERE l_id=:leaveID";
$durationStmt = $conn->prepare($durationQ);
$durationStmt->execute([":leaveID" => $leaveID]);
$durArr = $durationStmt->fetchAll();

foreach ($durArr as $lDetails) {
    $lstart = $lDetails['l_sdate'];
    $lend = $lDetails['l_edate'];
    $duration = $lDetails['l_duration'];
    $l_type = $lDetails['l_type'];
    $l_eid = $lDetails['l_eid'];
    $l_remarks = $lDetails['l_remarks'];
    $lwop = $lDetails['l_lwop'];
    $l_file = $lDetails['l_file'];
    if ($l_type != "mleave") {
        checkForHoliday();
    }
}

$clmn = "";
switch ($l_type) {
    case "vleave":
        $clmn = "lc_vl";
        break;
    case "sleave":
        $clmn = "lc_sl";
        break;
    case "eleave":
        $clmn = "lc_el";

        break;
    case "mleave":
        $clmn = "lc_pml";
        break;
    case "pleave":
        $clmn = "lc_pml";
        break;
    case "ptbleave":
        $clmn = "lc_ptbl";
        break;
}
$leave_remainQ = "SELECT $clmn FROM leave_confirmation WHERE lc_eid=:l_eid";
$leave_remainStmt = $conn->prepare($leave_remainQ);
$leave_remainStmt->execute([":l_eid" => $l_eid]);
$leave_remain = $leave_remainStmt->fetchColumn();

$leaveCount = $leave_remain - $duration;
$lwopCount = $lwop - $duration;
$x = 0;
if ($remarks == 1) {
    if ($leaveCount < 0) {
        $x = $lwop + abs($leaveCount);
        $updatelcQ = "UPDATE leave_confirmation SET $clmn=0 WHERE lc_eid=:l_eid";

        $updatelcStmt = $conn->prepare($updatelcQ);
        $updatelcStmt->execute([":l_eid" => $l_eid]);
        if (in_array($l_type, $lwopCol)) {
            $updateliQ = "UPDATE leave_info SET l_lwop=:x WHERE l_id=:leaveID";
            $updateliStmt = $conn->prepare($updateliQ);
            $updateliStmt->execute([":x" => $x, ":leaveID" => $leaveID]);
        }
    } else {
        $updatelcQ = "UPDATE leave_confirmation SET $clmn=:leaveCount WHERE lc_eid=:l_eid";
        $updatelcStmt = $conn->prepare($updatelcQ);
        $updatelcStmt->execute([":leaveCount" => $leaveCount, ":l_eid" => $l_eid]);
    }
} else {
    if ($l_remarks != NULL) {
        if ($lwopCount < 0) {
            $x = $leave_remain + abs($lwopCount);
            $updatelcQ = "UPDATE leave_confirmation SET $clmn=:x WHERE lc_eid=:l_eid";
            $updatelcStmt = $conn->prepare($updatelcQ);
            $updatelcStmt->execute([":x" => $x, ":l_eid" => $l_eid]);
            $updateliQ = "UPDATE leave_info SET l_lwop=0 WHERE l_id=:leaveID";
            $updateliStmt = $conn->prepare($updateliQ);
            $updateliStmt->execute([":leaveID" => $leaveID]);
        } else {
            $updateliQ = "UPDATE leave_info SET l_lwop=:lwopCount WHERE l_id=:leaveID";
            $updateliStmt = $conn->prepare($updateliQ);
            $updateliStmt->execute([":leaveID" => $leaveID, ":lwopCount" => $lwopCount]);
        }
    }
}
#endregion

#region main
$confirmQ = "UPDATE leave_info SET l_remarks=:remarks WHERE l_id=:leaveID";
$confirmStmt = $conn->prepare($confirmQ);
$confirmStmt->execute([":remarks" => $remarks, ":leaveID" => $leaveID]);
if ($remarks != 1) {
    include "rejectNotif.php";
}
echo "test";
#endregion

#region function
function checkForHoliday()
{
    global $connkdt;
    global $conn;
    global $lstart;
    global $lend;
    global $duration;
    global $leaveID;
    $holCountQ = "SELECT COUNT(*) FROM kdtholiday WHERE (fldDate >= '$lstart' AND fldDate<='$lend')";
    $holCountStmt = $connkdt->query($holCountQ);
    if ($holCountStmt->rowCount() > 0) {
        $holCount = $holCountStmt->fetchColumn();
        $duration -= $holCount;
        $udQ = "UPDATE leave_info SET l_duration='$duration' WHERE l_id='$leaveID'";
        $udStmt = $conn->query($udQ);
    }
}
#endregion
