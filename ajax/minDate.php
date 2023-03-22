<?php

// $wkDay = date("w",strtotime($dtSelect));
// switch($wkDay){
//     case "0":
//         $lastWorkingDay = date("d", strtotime($dtSelect."-2 day"));
//         break;
//     case "1":
//         $lastWorkingDay = date("d", strtotime($dtSelect."-3 day"));
//         break;
//     default:
//         $lastWorkingDay = date("d", strtotime($dtSelect."-1 day"));
//         break;
// }
#region Database Connection
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Initialize Variable
date_default_timezone_set('Asia/Manila');
$dtSelect=date("Y-m-d");
if(isset($_REQUEST['dtSel'])){
    $dtSelect=$_REQUEST['dtSel'];
}
$minDate=date("Y-m-d", strtotime($dtSelect."-1 day"));
#endregion
#region Query Count
while(!isWorkDay($minDate)){
    $minDate=date("Y-m-d", strtotime($minDate."-1 day"));
}
#endregion
#region Functions
function isWorkDay($selDate){
    GLOBAL $connkdt;
    $isWorkday=TRUE;
    if(date('N', strtotime($selDate)) >= 6){
        $isWorkday=FALSE;
    }
    $workDayQ="SELECT fldHolidayType FROM kdtholiday WHERE fldDate=:selDate AND fldLocation='KDT'";
    $workDayStmt=$connkdt->prepare($workDayQ);
    $workDayStmt->execute([":selDate"=>$selDate]);
    $workDayType=$workDayStmt->fetchColumn();
    if($workDayStmt->rowCount()>0){
        if($workDayType!="2"){
            $isWorkday=FALSE;
        }
        else{
            $isWorkday=TRUE;
        }
    }
    return $isWorkday;
}
#endregion
echo $minDate;
?>