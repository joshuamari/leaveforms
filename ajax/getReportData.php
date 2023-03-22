<?php
#region require Database Connetions
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region initialize variables
$firstDay=date("Y-m-01");
$lastDay=date("Y-m-16");
$ymSel=$firstDay;
if(isset($_REQUEST['ymSel'])){
    $ymSel=$_REQUEST['ymSel'];
}
$firstDay=date("Y-m-01",strtotime($ymSel));
$lastDay=date("Y-m-16",strtotime($ymSel));
$cutOff="First Half";
if(isset($_REQUEST['cutOff'])){
    $cutOff=$_REQUEST['cutOff'];
}
if($cutOff=="Second Half"){
    $lastDay=date('Y-m-d',strtotime($firstDay.'+ 1 month'));
    $firstDay=date("Y-m-16",strtotime($ymSel));
}
if($cutOff=="Monthly"){
    $lastDay=date('Y-m-d',strtotime($firstDay.'+ 1 month')); 
}
$dateCompare="l_edate >= '$firstDay' AND l_sdate<'$lastDay'";

$memSel=array();
if(isset($_REQUEST['memSel'])){
    $memSel=$_REQUEST['memSel'];
}
$dataArray=array();
//const hdg = ['55||sl_02_0,vl_05_1,vl_04_0','243||vl_02_0'];
#endregion

#region Query
foreach($memSel AS $mems){
    $daItem="$mems||";
    $leaveQuery="SELECT * FROM leave_info WHERE l_eid=:mems AND $dateCompare AND l_remarks=1 ORDER BY l_sdate";
    $leaveStatement=$conn->prepare($leaveQuery);
    $leaveStatement->execute([":mems"=>$mems]);
    $memLArr=$leaveStatement->fetchAll();
    foreach($memLArr AS $memLeaves){
        $lDayType=$memLeaves['l_dtype'];
        $lType=$memLeaves['l_type'];
        $lStartDate=$memLeaves['l_sdate'];
        $lEndDate=$memLeaves['l_edate'];
        $lDuration=0.5;
        if($lDayType=="0"){
            $lDuration = getDuration($lStartDate,$lEndDate);
        }
        $lwop=$memLeaves['l_lwop'];
        $lwopCount=$lDuration;
        $remains=$lDuration-$lwop;
        if($lDuration>=1){
            while(strtotime($lStartDate)<=strtotime($lEndDate)){
                $lCount=1;
                if(isWorkDay($lStartDate)){
                    $dday=date("d",strtotime($lStartDate));
                    if($remains<1){
                        // $lType="lwop";
                        if($remains>=0){
                            $lCount=1-$remains;
                        }
                        $lCount=-($lCount);
                    }
                    $remains--;
                    if(strtotime($lStartDate)<strtotime($lastDay) && strtotime($lStartDate)>=strtotime($firstDay)){
                        $daItem.=$lType."_".$dday."_".$lDayType."_".$lCount.",";
                    }
                    // $dday=date("d",strtotime($lStartDate));
                    // if($lwop>=$lwopCount){
                    //     $lType="lwop";
                    // }
                    // $daItem.=$lType."_".$dday."_".$lDayType.",";
                    // $lwopCount--;
                }
                $lStartDate=date("Y-m-d",strtotime($lStartDate."+ 1 day"));
            }
        }
        else{
            if(isWorkDay($lStartDate)){
                $dday=date("d",strtotime($lStartDate));
                $lCount=0.5;
                if($lwop>0){
                    // $lType="lwop";
                    $lCount=-($lwop);
                }
                $daItem.=$lType."_".$dday."_".$lDayType."_".$lCount.",";
            }
        }
    }
    $daItem=rtrim($daItem, ',');
    array_push($dataArray,$daItem);
}
#endregion

#region Functions
function getDuration($sdate,$edate){
    $countDur=0;
    if(!empty($sdate)){
        while($sdate<=$edate){
            if(isWorkDay($sdate)){
                $countDur++;
            }
            $sdate = date("Y-m-d",strtotime($sdate."+1 day"));
        }
    }
    return $countDur;
}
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
echo json_encode($dataArray);
?>