<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables`

#endregion

#region main
//TRUNCATE MUNA
$truncQ = "TRUNCATE leave_confirmation";
$truncStmt = $conn->query($truncQ);
//

//TAPOS RESET SA DEC2022 START COUNT
$revertQ = "INSERT INTO `leave_confirmation` (`lc_id`, `lc_eid`, `lc_vl`, `lc_sl`, `lc_el`, `lc_pml`) VALUES
(1, 8, 10, 30, 5, 0),
(2, 10, 2.25, 30, 5, 0),
(3, 18, 2, 30, 5, 0),
(4, 21, 10, 30, 5, 0),
(5, 25, 1.5, 30, 5, 0),
(6, 30, 10, 30, 5, 0),
(7, 34, 10, 30, 5, 0),
(8, 37, 9, 30, 5, 0),
(9, 40, 10, 30, 5, 0),
(10, 55, 7, 30, 5, 0),
(11, 61, 10, 30, 5, 0),
(12, 101, 3.25, 30, 5, 0),
(13, 104, 10, 30, 5, 0),
(14, 107, 10, 30, 5, 0),
(15, 117, 10, 30, 5, 0),
(16, 121, 1.5, 30, 5, 0),
(17, 122, 2, 3, 5, 0),
(18, 134, 10, 30, 5, 0),
(19, 145, 3.25, 30, 5, 0),
(20, 158, 6, 30, 5, 0),
(21, 172, 1.25, 1.5, 0, 0),
(22, 173, 10, 30, 5, 0),
(23, 174, 8.5, 30, 5, 0),
(24, 185, 3.75, 30, 5, 0),
(25, 194, 1.5, 30, 5, 0),
(26, 209, 3, 30, 5, 0),
(27, 212, 4.5, 30, 5, 0),
(28, 215, 2, 30, 5, 0),
(29, 221, 5, 30, 5, 0),
(30, 222, 1.5, 30, 5, 0),
(31, 223, 1.25, 30, 5, 0),
(32, 224, 1.25, 30, 5, 0),
(33, 226, 8, 30, 5, 0),
(34, 230, 2.5, 30, 5, 0),
(35, 238, 3, 30, 5, 0),
(36, 240, 1.25, 30, 5, 0),
(37, 243, 2.5, 30, 5, 0),
(38, 252, 10, 30, 5, 0),
(39, 256, 1.25, 1.5, 0, 0),
(40, 257, 1.25, 30, 5, 0),
(41, 259, 1.25, 30, 5, 0),
(42, 260, 10, 30, 5, 0),
(43, 261, 7, 30, 5, 0),
(44, 262, 1.5, 30, 5, 0),
(45, 263, 2.5, 30, 5, 0),
(46, 264, 8.5, 30, 5, 0),
(47, 265, 1.25, 30, 5, 0),
(48, 268, 3.25, 30, 5, 0),
(49, 270, 5.5, 30, 5, 0),
(50, 272, 5, 30, 5, 0),
(51, 279, 2.5, 30, 5, 0),
(52, 281, 3.75, 30, 5, 0),
(53, 283, 3.75, 30, 5, 0),
(54, 284, 6, 30, 5, 0),
(55, 288, 3.5, 30, 5, 0),
(56, 290, 10, 30, 5, 0),
(57, 291, 9, 30, 5, 0),
(58, 293, 1.25, 30, 5, 0),
(59, 295, 10, 30, 5, 0),
(60, 296, 3, 30, 5, 0),
(61, 299, 10, 30, 5, 0),
(62, 301, 7.5, 30, 5, 0),
(63, 302, 10, 28.5, 5, 0),
(64, 305, 2.5, 30, 5, 0),
(65, 306, 4.5, 30, 5, 0),
(66, 307, 10, 30, 5, 0),
(67, 310, 9.5, 30, 5, 0),
(68, 311, 10, 30, 5, 0),
(69, 312, 1.5, 25.5, 5, 0),
(70, 313, 6.75, 30, 5, 0),
(71, 314, 7.75, 30, 5, 0),
(72, 316, 9.5, 30, 5, 0),
(73, 320, 3, 30, 5, 0),
(74, 321, 10, 30, 5, 0),
(75, 322, 10, 30, 5, 0),
(76, 323, 9.5, 30, 5, 0),
(77, 328, 6.5, 30, 5, 0),
(78, 329, 3.75, 28.25, 5, 0),
(79, 330, 10, 30, 5, 0),
(80, 333, 10, 30, 5, 0),
(81, 334, 3.75, 30, 5, 0),
(82, 335, 4, 30, 5, 0),
(83, 338, 10, 30, 5, 0),
(84, 344, 10, 30, 5, 0),
(85, 345, 6, 30, 5, 0),
(86, 346, 1.5, 30, 5, 0),
(87, 348, 1.25, 30, 5, 0),
(88, 350, 5, 30, 5, 0),
(89, 352, 3.5, 30, 5, 0),
(90, 355, 5.75, 30, 5, 0),
(91, 356, 1.25, 30, 5, 0),
(92, 357, 10, 30, 5, 0),
(93, 358, 5.25, 30, 5, 0),
(94, 367, 3.75, 30, 5, 0),
(95, 370, 10, 30, 5, 0),
(96, 371, 1.25, 30, 5, 0),
(97, 372, 10, 30, 5, 0),
(98, 373, 5.5, 30, 5, 0),
(99, 376, 3.75, 30, 5, 0),
(100, 377, 4.75, 30, 5, 0),
(101, 381, 10, 26, 5, 0),
(102, 382, 3.75, 30, 5, 0),
(103, 383, 10, 30, 5, 0),
(104, 384, 6, 30, 0, 0),
(105, 385, 3.75, 30, 5, 0),
(106, 386, 4, 30, 5, 0),
(107, 387, 1.25, 30, 5, 0),
(108, 388, 3.75, 30, 5, 0),
(109, 389, 2.25, 30, 5, 0),
(110, 390, 4.5, 30, 5, 0),
(111, 391, 1.25, 30, 5, 0),
(112, 396, 10, 30, 5, 0),
(113, 398, 10, 30, 5, 7),
(114, 401, 10, 30, 5, 0),
(115, 402, 6.25, 28, 5, 0),
(116, 404, 10, 30, 5, 0),
(117, 406, 4.25, 30, 5, 0),
(118, 407, 10, 30, 5, 0),
(119, 409, 2.75, 30, 5, 0),
(120, 410, 5.25, 30, 5, 7),
(121, 411, 2.75, 30, 5, 0),
(122, 412, 5, 30, 5, 0),
(123, 413, 2.25, 30, 5, 0),
(124, 414, 4.75, 30, 5, 0),
(125, 415, 4, 30, 5, 0),
(126, 416, 10, 30, 5, 0),
(127, 417, 5.5, 30, 5, 0),
(128, 419, 8, 30, 5, 0),
(129, 420, 10, 30, 5, 0),
(130, 421, 4.75, 30, 5, 0),
(131, 422, 7, 30, 5, 0),
(132, 423, 4.5, 30, 5, 0),
(133, 424, 2.5, 30, 5, 0),
(134, 425, 3.75, 30, 5, 0),
(135, 426, 2.75, 30, 5, 0),
(136, 427, 4, 30, 5, 0),
(137, 428, 1.25, 30, 5, 0),
(138, 429, 10, 30, 5, 0),
(139, 430, 1.25, 30, 5, 0),
(140, 432, 9.25, 30, 5, 0),
(141, 433, 7.5, 30, 5, 0),
(142, 434, 10, 30, 5, 0),
(143, 435, 2.5, 30, 5, 0),
(144, 436, 10, 30, 5, 0),
(145, 437, 4.25, 30, 5, 0),
(146, 438, 10, 30, 5, 0),
(147, 439, 3.5, 30, 5, 0),
(148, 440, 1.25, 30, 5, 0),
(149, 444, 10, 30, 5, 0),
(150, 445, 7.25, 15, 5, 0),
(151, 447, 10, 28.75, 5, 0),
(152, 448, 4.75, 30, 5, 0),
(153, 449, 3.75, 25.75, 5, 0),
(154, 450, 5.75, 26.25, 5, 0),
(155, 452, 6.75, 30, 5, 0),
(156, 454, 3.75, 30, 5, 0),
(157, 455, 9, 30, 5, 0),
(158, 456, 5, 30, 5, 0),
(159, 459, 7.75, 13.75, 5, 0),
(160, 460, 7.75, 13.75, 5, 0),
(161, 461, 3.25, 13.75, 5, 0),
(162, 462, 3, 13.75, 5, 0),
(163, 463, 7.75, 13.75, 5, 0),
(164, 464, 8.75, 13.75, 5, 0),
(165, 465, 4.75, 13.75, 5, 0),
(166, 466, 6.75, 13.75, 5, 0),
(167, 467, 2.5, 12.75, 5, 0),
(168, 468, 4, 13.75, 5, 0),
(169, 469, 0, 0, 0, 0),
(170, 470, 0, 0, 0, 0),
(171, 471, 0, 0, 0, 0),
(172, 472, 0, 0, 0, 0),
(173, 473, 0, 0, 0, 0),
(174, 474, 0, 0, 0, 0),
(175, 475, 0, 0, 0, 0),
(176, 477, 0, 0, 0, 0),
(177, 478, 0, 0, 0, 0),
(178, 479, 0, 0, 0, 0),
(179, 480, 0, 0, 0, 0),
(180, 481, 0, 0, 0, 0),
(181, 482, 0, 0, 0, 0),
(182, 483, 0, 0, 0, 0),
(183, 484, 0, 0, 0, 0),
(184, 485, 0, 0, 0, 0),
(185, 486, 0, 0, 0, 0),
(186, 487, 0, 0, 0, 0),
(187, 488, 0, 0, 0, 0),
(188, 20001, 12, 0, 0, 0),
(189, 20002, 0, 0, 0, 0),
(190, 489, 0.625, 0.625, 0, 0),
(191, 490, 0, 0, 0, 0),
(192, 491, 0, 0, 0, 0),
(193, 492, 0, 0, 0, 0),
(194, 493, 0, 0, 0, 0),
(195, 494, 0, 0, 0, 0),
(196, 495, 0, 0, 0, 0),
(197, 496, 0, 0, 0, 0),
(198, 20003, 0, 0, 0, 0),
(199, 497, 0, 0, 0, 0),
(200, 498, 0, 0, 0, 0),
(201, 499, 0, 0, 0, 0),
(202, 500, 0, 0, 0, 0),
(203, 501, 0, 0, 0, 0),
(204, 502, 0, 0, 0, 0),
(205, 503, 0, 0, 0, 0),
(206, 504, 0, 0, 0, 0),
(207, 505, 0, 0, 0, 0),
(208, 506, 0, 0, 0, 0),
(209, 507, 0, 0, 0, 0),
(210, 508, 0, 0, 0, 0),
(211, 509, 0, 0, 0, 0),
(212, 510, 0, 0, 0, 0),
(213, 511, 0, 0, 0, 0),
(214, 513, 0, 0, 0, 0),
(215, 514, 0, 0, 0, 0)
";
$revertStmt = $conn->query($revertQ);
//
$startMonth = "2022-12-01";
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
            $addTo = 0;
            switch ($clmn) {
                case "lc_vl":
                    if (($smonth != $emonth) && !checkNewHire($leid, $yr)) {
                        // if (checkFirstEarn($leid, $yr)) {
                        //     $leave_remain = 3.75;
                        //     // $addTo = 1;
                        // } else {
                        //     $leave_remain = $vl + 1.25;
                        //     $addTo = 0.25;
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
            $x = 0;
            if ($leaveCount < 0) {
                $leaveCount -= $addTo;
                $x = abs($leaveCount);
                if ($l_id == 2963) {
                    $addTo = 2.75;
                }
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
require_once "reconfirm2.php";
#region function

function getLeave($typ, $eid)
{
    global $conn;
    $leave_remain = 0;

    $leave_remainQ = "SELECT $typ FROM leave_confirmation WHERE lc_eid=:l_eid";
    $leave_remainStmt = $conn->prepare($leave_remainQ);
    $leave_remainStmt->execute([":l_eid" => $eid]);
    $leave_remain = $leave_remainStmt->fetchColumn();
    return $leave_remain;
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
function checkNoEarn($empNum)
{
    global $conn;
    global $currentDate;
    $curDateMonth = date("Y-m-d", $currentDate);
    $vool = FALSE;
    $mlQ = "SELECT * FROM leave_info WHERE l_eid=:empNum AND l_type IN ('lleave','mleave') AND (:curDateMonth BETWEEN leave_info.l_sdate AND leave_info.l_edate) AND l_remarks=1";
    $mlStmt = $conn->prepare($mlQ);
    $mlStmt->execute([":empNum" => $empNum, ":curDateMonth" => $curDateMonth]);
    if ($mlStmt->rowCount() > 0) {
        $vool = TRUE;
    }
    return $vool;
}
function checkNewHire($empnum, $yr)
{
    global $connkdt;
    global $kdtPresident;
    $vool = FALSE;
    $currentDate = strtotime(date("$yr-01") . "+1 month");
    $ctrlList = "AND fldEmployeeNum NOT IN (";
    $ctrlQuery = "SELECT ep.fldEmployeeNum FROM emp_prof AS ep JOIN kdtpositions AS kp ON ep.fldDesig=kp.fldAcro WHERE kp.fldFull LIKE '%Contractual%'";
    $ctrlStmt = $connkdt->query($ctrlQuery);
    if ($ctrlStmt->rowCount() > 0) {
        $ctrlArr = $ctrlStmt->fetchAll();
        foreach ($ctrlArr as $ctrls) {
            $empNum = $ctrls['fldEmployeeNum'];
            $ctrlList .= "'$empNum',";
        }
    }
    $ctrlList .= "'$kdtPresident')";
    $hiredQuery = "SELECT fldDateHired FROM emp_prof WHERE fldNick<>'' $ctrlList AND fldEmployeeNum = '$empnum'";
    $hiredStmt = $connkdt->query($hiredQuery);
    if ($hiredStmt->rowCount() > 0) {
        $dateHired = $hiredStmt->fetchColumn();
        $ninemonthsDate = strtotime(date("Y-m-01", strtotime($dateHired . "+ 9 months")));
        if ($currentDate < $ninemonthsDate) {
            $vool = TRUE;
        } else {
            $vool = FALSE;
        }
    }

    return $vool;
}
function checkFirstEarn($empnum, $yr)
{
    global $connkdt;
    global $kdtPresident;
    $vool = FALSE;
    $currentDate = strtotime(date("$yr-01") . "+1 month");
    $ctrlList = "AND fldEmployeeNum NOT IN (";
    $ctrlQuery = "SELECT ep.fldEmployeeNum FROM emp_prof AS ep JOIN kdtpositions AS kp ON ep.fldDesig=kp.fldAcro WHERE kp.fldFull LIKE '%Contractual%'";
    $ctrlStmt = $connkdt->query($ctrlQuery);
    if ($ctrlStmt->rowCount() > 0) {
        $ctrlArr = $ctrlStmt->fetchAll();
        foreach ($ctrlArr as $ctrls) {
            $empNum = $ctrls['fldEmployeeNum'];
            $ctrlList .= "'$empNum',";
        }
    }
    $ctrlList .= "'$kdtPresident')";
    $hiredQuery = "SELECT fldDateHired FROM emp_prof WHERE fldNick<>'' $ctrlList AND fldEmployeeNum = '$empnum'";
    $hiredStmt = $connkdt->query($hiredQuery);
    if ($hiredStmt->rowCount() > 0) {
        $dateHired = $hiredStmt->fetchColumn();
        $ninemonthsDate = strtotime(date("Y-m-01", strtotime($dateHired . "+ 9 months")));
        if ($currentDate == $ninemonthsDate) {
            $vool = TRUE;
        } else {
            $vool = FALSE;
        }
    }

    return $vool;
}
#endregion
