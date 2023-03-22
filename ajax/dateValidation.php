<?php
#region Database Connection
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Initialize Variable
date_default_timezone_set('Asia/Manila');
$dtSelect=date("Y-m-d");
if(isset($_REQUEST['dtSel'])){
    $dtSelect=$_REQUEST['dtSel'];
}
#endregion
#region Query Count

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
echo json_encode(isWorkDay($dtSelect));
?>