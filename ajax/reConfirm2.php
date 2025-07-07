<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables`

$marchers = array(490, 491, 492, 493, 494, 495, 496);
#endregion
$start2024 = "2023-12-01";
$ngayon = date("Y-m-d");
if (strtotime($ngayon) < strtotime($start2024)) {
    echo "di pa to";
    // die();
    die('<script>window.close();</script>');
} else {
    echo "eto na";
}
#region truncate
// $truncQ = "TRUNCATE leave_confirmation";
// $truncStmt = $conn->query($truncQ);
#endregion

#region reset
//2023 Dec Start
$vlQ = "UPDATE `leave_confirmation` SET `lc_vl` = CASE WHEN `lc_vl` > 10 THEN 10 ELSE `lc_vl` END";
$vlStmt = $conn->query($vlQ);
$slQ = "UPDATE `leave_confirmation` SET `lc_sl` = CASE WHEN `lc_sl` > 30 THEN 30 ELSE `lc_sl` END";
$slStmt = $conn->query($slQ);
#endregion

#region main
//
$startMonth = "2024-01-01";
$currentMonth = date("Y-m-01");
$yrs = array();
while ($startMonth <= $currentMonth) {
    $yearLike = substr($startMonth, 0, 7);
    array_push($yrs, $yearLike);
    $startMonth = date("Y-m-01", strtotime($startMonth . "+ 1 month"));
}
$count = 1;
foreach ($yrs as $yr) {
    $noEarn = array();
    $insertQuery = "SELECT * FROM leave_info WHERE l_remarks=1 AND l_type IN ('vleave','sleave') AND l_sdate LIKE '%$yr%' ORDER BY l_sdate ASC";
    $insertStmt = $conn->query($insertQuery);
    $arr = $insertStmt->fetchAll();
    if ($insertStmt->rowCount() > 0) {
        foreach ($arr as $entries) {
            $l_id = $entries['l_id'];
            $leid = $entries['l_eid'];
            $l_type = $entries['l_type'];
            $l_sdate = $entries['l_sdate'];
            $l_edate = $entries['l_edate'];
            $smonth = date('m', strtotime($l_sdate));
            $emonth = date('m', strtotime($l_edate));
            $l_dtype = $entries['l_dtype'];
            $l_duration = 0.5;
            if ($l_dtype == 0) {
                $l_duration = getDuration($l_sdate, $l_edate);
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
                case "pleave":
                    $clmn = "lc_pml";
                    break;
                case "mleave":
                    $clmn = "lc_pml";
                    break;
                case "ptbleave":
                    $clmn = "lc_ptbl";
                    break;
            }
            $vl = getLeave($clmn, $leid);
            $sl = getLeave($clmn, $leid);
            $el = getLeave($clmn, $leid);
            $pml = getLeave($clmn, $leid);
            $ptbl = getLeave($clmn, $leid);
            if ($l_id == 2991) {
                echo "eto VL ni $leid sa month ng $yr: " . $vl;
            }
            $addTo = 0;
            switch ($clmn) {
                case "lc_vl":
                    if (($smonth != $emonth) && !checkNewHire($leid, $yr)) {
                        // if (checkFirstEarn($leid, $yr)) {
                        //     $leave_remain = 3.75;
                        // } else {
                        //     $leave_remain = $vl + 1.25;
                        // }
                        $leave_remain = $vl + 1.25;
                        $addTo = 0.25;
                        array_push($noEarn, $leid);
                    } else {
                        $leave_remain = $vl;
                    }
                    break;
                case "lc_sl":
                    $leave_remain = $sl;
                    break;
                case "lc_el":
                    $leave_remain = $el;
                    break;
                case "lc_pml":
                    $leave_remain = $pml;
                    break;
                case "lc_ptbl":
                    $leave_remain = $ptbl;
                    break;
            }
            $leaveCount = $leave_remain - $l_duration;
            if ($l_id == 2991) {
                echo "LC: $leaveCount , LR: $leave_remain , LD: $l_duration";
            }

            $x = 0;
            if ($leaveCount < 0) {
                $leaveCount -= $addTo;
                $x = abs($leaveCount);
                $updatelcQ = "UPDATE leave_confirmation SET $clmn=:addTo WHERE lc_eid=:l_eid";
                $updatelcStmt = $conn->prepare($updatelcQ);
                $updatelcStmt->execute([":l_eid" => $leid, ":addTo" => $addTo]);
                $updateliQ = "UPDATE leave_info SET l_lwop=:x WHERE l_id=:leaveID";
                $updateliStmt = $conn->prepare($updateliQ);
                $updateliStmt->execute([":x" => $x, ":leaveID" => $l_id]);
            } else {
                $updatelcQ = "UPDATE leave_confirmation SET $clmn=:leaveCount WHERE lc_eid=:l_eid";
                $updatelcStmt = $conn->prepare($updatelcQ);
                $updatelcStmt->execute([":leaveCount" => $leaveCount, ":l_eid" => $leid]);

                $updateliQ = "UPDATE leave_info SET l_lwop=0 WHERE l_id=:leaveID";
                $updateliStmt = $conn->prepare($updateliQ);
                $updateliStmt->execute([":leaveID" => $l_id]);
            }
            // echo "$l_id,$leid,$vl,$sl,$leaveCount<br>";
        }
    }
    if ($count < count($yrs)) {
        require "leaveAccumulation.php";
    }
    $count++;
}

#endregion

echo '<script>window.close();</script>';
#region function

#endregion
