<?php
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';


$currentDate = strtotime(date("$yr-01") . "+1 month");
$rehire = array();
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
// $ctrlList=rtrim($empList,",");
$ctrlList .= "'$kdtPresident')";
$rehireQ = "SELECT * FROM `emp_prof` WHERE fldNick<>'' $ctrlList GROUP BY fldName HAVING COUNT(fldName)>1";
$rehireStmt = $connkdt->query($rehireQ);
if ($rehireStmt->rowCount() > 0) {
    $rehireArr = $rehireStmt->fetchAll();
    foreach ($rehireArr as $rh) {
        array_push($rehire, $rh['fldName']);
    }
}
//#region renew contract
if (date("Y-m-d", $currentDate) == "2023-04-01") {
    $newBalQ = "UPDATE leave_confirmation SET lc_vl=15 WHERE lc_eid=20002";
    $newBalStmt = $conn->query($newBalQ);
}

if (date("Y-m-d", $currentDate) == "2023-07-01") {
    $newBalQ = "UPDATE leave_confirmation SET lc_vl=15 WHERE lc_eid=20001";
    $newBalStmt = $conn->query($newBalQ);
}
$sirSeseNoEarn = ['2023-06-01', '2023-07-01', '2023-08-01', '2023-09-01', '2023-10-01'];
$sirSeseHalfEarn = '2023-11-01';
//#endregion
$marchers = array(490, 491, 492, 493, 494, 495, 496);
$hiredQuery = "SELECT fldEmployeeNum,fldDateHired,fldName,fldGender FROM emp_prof WHERE fldNick<>'' $ctrlList";
$hiredStmt = $connkdt->query($hiredQuery);
if ($hiredStmt->rowCount() > 0) {
    while ($rowShow = $hiredStmt->fetch()) {
        $sladd = 0;
        $vladd = 0;
        $eNum = $rowShow['fldEmployeeNum'];
        $dateHired = $rowShow['fldDateHired'];
        $ename = $rowShow['fldName'];
        $eGender = $rowShow['fldGender'];
        $ninemonthsDate = strtotime(date("Y-m-01", strtotime($dateHired . "+ 9 months")));
        $threeyearsDate = strtotime(date("Y-m-01", strtotime($dateHired . "+ 3 years")));
        $startmonthDate = strtotime(date("Y-m-01", strtotime($dateHired . "+ 1 month")));
        $startEarnDate = $ninemonthsDate;
        if (in_array($ename, $rehire)) {
            $startEarnDate = $startmonthDate;
            // echo date("Y-m-d",$currentDate);
            // echo "<br>".date("Y-m-d",$startEarnDate);
        }
        if ($currentDate >= $startEarnDate && $currentDate <= $threeyearsDate) {
            $sladd = 1.25; //PAPALITAN TO GALING DB SOON TINATAMAD LANG AKO NGAYON
            $vladd = 1.25; //PAPALITAN TO GALING DB SOON TINATAMAD LANG AKO NGAYON
        }
        if ($currentDate > $threeyearsDate) {
            $sladd = 1.5; //PAPALITAN TO GALING DB SOON TINATAMAD LANG AKO NGAYON
            $vladd = 1.25; //PAPALITAN TO GALING DB SOON TINATAMAD LANG AKO NGAYON
        }
        if ($currentDate == $ninemonthsDate && !in_array($ename, $rehire)) {
            $sladd = 3.75;
            $vladd = 3.75;
        }
        if (checkNoEarn($eNum)) {
            $sladd = 0;
            $vladd = 0;
        }
        if (in_array($eNum, $noEarn)) {
            $vladd = 0;
        }
        if ($eNum == 238 && in_array($currentDate, $sirSeseNoEarn)) {
            $sladd = 0;
            $vladd = 0;
        }
        if ($eNum == 238 && $currentDate == $sirSeseHalfEarn) {
            $sladd = 0.75;
            $vladd = 0.625;
        }
        if (date("Y-m-d", $currentDate == '2023-12-01') && in_array($eNum, $marchers)) {
            echo $eNum . "and" . $vladd;
        }
        $getQuery = "SELECT lc_vl,lc_sl FROM leave_confirmation WHERE lc_eid = $eNum";
        $getStmt = $conn->query($getQuery);
        if ($getStmt->rowCount() > 0) {
            while ($rowShow = $getStmt->fetch()) {
                $vlcount = $rowShow['lc_vl'];
                $slcount = $rowShow['lc_sl'];
                $vlcount += $vladd;
                $slcount += $sladd;
                $insertQuery = "UPDATE leave_confirmation SET lc_vl =:vlcount, lc_sl=:slcount WHERE lc_eid = :eNum";
                $insertStmt = $conn->prepare($insertQuery);
                $insertStmt->execute([":eNum" => $eNum, ":vlcount" => $vlcount, ":slcount" => $slcount]);
            }
        }
    }
}
require_once "clickAccumulation.php";
