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
// $empNum="488";
// $sDate="2023-01-16";
// $eDate="2023-05-15";
$sDay=$sDate;
$conflict=0;
#endregion

#region main
while($sDay<=$eDate){
    $conflictQ="SELECT * FROM `leave_info` WHERE l_eid='$empNum' AND (l_sdate<='$sDay' AND l_edate>='$sDay')";
    $conflictStmt=$conn->query($conflictQ);
    if($conflictStmt->rowCount()>0){
        $conflict="There is a conflict on your application. Please check your booked leaves";
        break;
    }
    $sDay=date('Y-m-d',strtotime($sDay."+1 day"));
}
#endregion

#region function

#endregion
echo $conflict;
?>