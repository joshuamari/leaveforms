<?php
#region require Database Connetions
require_once '../Includes/formsdb.php';
#endregion

#region initialize variables
$firstDay=date("Y-m-01");
$lastDay=date("Y-m-16");
$ymSel=$firstDay;
if(isset($_REQUEST['ymSel'])){
    $ymSel=$_REQUEST['ymSel'];
}
$cutOff="";
if(isset($_REQUEST['cutOff'])){
    $cutOff=$_REQUEST['cutOff'];
}
if($cutOff=="Second Half"){
    $lastDay=date('Y-m-d',strtotime($firstDay.'+ 1 month'));
    $firstDay=date("Y-m-16");
}
$memSel=array();
if(isset($_REQUEST['memSel'])){
    $memSel=$_REQUEST['memSel'];
}
$dataArray=array();
//const hdg = ['55||sl_02_0,vl_05_1,vl_04_0','243||vl_02_0'];
#endregion

#region Query
foreach($memSel AS $mems){
    $dateLeave=array();
    $leaveQuery="SELECT * FROM leave_info WHERE l_eid=:mems AND (l_sdate>=:firstDay AND l_edate<:lastDay) AND l_remarks=1";
    $leaveStatement=$conn->prepare($leaveQuery);
    $leaveStatement->execute([":mems"=>$mems,":firstDay"=>$firstDay,":lastDay"=>$lastDay]);
    $memLArr=$leaveStatement;
    foreach($memLArr AS $memLeaves){
        if($memLeaves['l_duration']>1){

        }
        else{
            array_push($dateLeave,$memLeaves['l_sdate']);
        }
    }
}
#endregion
echo json_encode($dataArray);
?>