<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables
$empNum=$_POST['empNum'];
$sDate=$_POST['sDate'];
$eDate=$_POST['eDate'];
$sDay=$sDate;
$conflict=0;
#endregion

#region main
do{
    $conflictQ="SELECT * FROM `leave_info` WHERE l_eid='$empNum' AND (l_sdate<='$sDay' AND l_edate>='$sDay')";
    $conflictStmt=$conn->query($conflictQ);
    if($conflictStmt->rowCount()>0){
        $conflict="There is a conflict on your application. Please check your booked leaves";
        break;
    }
    $sDay=date('Y-m-d',strtotime($sDay."+1 day"));
}
while($sDate!=$eDate);
#endregion

#region function

#endregion
echo $conflict;
?>