<?php
#region Database Connection
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Initialize Variable
date_default_timezone_set('Asia/Manila');
$dtStart=$_REQUEST['dtStart'];
$dtEnd=$_REQUEST['dtEnd'];
$countDur=0;
#endregion
#region Query Count
if(!empty($dtStart)){
    while($dtStart<=$dtEnd){
        if(isWorkDay($dtStart)){
            $countDur++;
        }
        $dtStart = date("Y-m-d",strtotime($dtStart."+1 day"));
    }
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
// echo json_encode(isWorkDay($dtSelect));
echo $countDur;
?>