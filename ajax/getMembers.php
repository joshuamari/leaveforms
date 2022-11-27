<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Set Timezone
date_default_timezone_set('Asia/Manila');
#endregion
#region Initizalize Variables

$grpsel= '';
if (isset($_REQUEST['grpsel'])) {
    $grpsel = $_REQUEST['grpsel'];
}
$datesel = $_REQUEST['datesel'];
$dateSel = explode('-',$datesel);
$dateQ=$dateSel[0].$dateSel[1];
$empDisplay=array();
$output = '';

#endregion

#region Main
$memQ = "SELECT * FROM emp_prof WHERE fldGroup='$grpsel' AND fldActive=1 AND fldNick<>''";
$memStmt=$connkdt->query($memQ);
$memArr=$memStmt->fetchAll();
foreach($memArr AS $mem){
    $memberid=$mem['fldEmployeeNum'];
    $member=$mem['fldFirstname']." ".$mem['fldSurname'];
    $output .= "<p class='btn btn-secondary  w-100 member' dataid='$memberid'> $member </p>";
}

    echo $output;
 
    
#endregion

?>