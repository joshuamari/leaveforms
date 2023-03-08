<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Set Timezone
date_default_timezone_set('Asia/Manila');
#endregion
#region Initizalize Variables

$grpsel= 'ALL';
$grpStmt= "";
if (!empty($_REQUEST['grpsel'])) {
    $grpsel = $_REQUEST['grpsel'];
    $grpStmt="fldGroup='$grpsel' AND";
}
$datesel = $_REQUEST['datesel'];
$dateSel = explode('-',$datesel);
$dateQ=$dateSel[0].$dateSel[1];
$empDisplay=array();
$output = '';

#endregion

#region Main
$memQ = "SELECT * FROM emp_prof WHERE $grpStmt fldActive=1 AND fldNick<>''";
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