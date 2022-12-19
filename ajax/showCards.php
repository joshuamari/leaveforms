<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Set Timezone
date_default_timezone_set('Asia/Manila');
#endregion
#region Initizalize Variables

$empNum= '';
if (isset($_REQUEST['empNum'])) {
    $empNum = $_REQUEST['empNum'];
}
$homeCard= 'all';
if (isset($_REQUEST['homeCard'])) {
    $homeCard = $_REQUEST['homeCard'];
}
$output = '<div class="card col-3  d-flex  justify-content-start shadow">
<div class="imgLogo">
    <i class="bx bx-book-alt"></i>
</div>
<div class="content">
    <div class="details">
        <h3 class="mb-2">Leave Application<br><span class="badge bg-warning text-dark ">Pending</span></h3>
        <div class="data pt-4">
            <h3>Date filed:<span> 2020/12/06</span></h3>
            
        </div>
        <br>
        <hr>
        <div class="checkers d-flex justify-content-center">
            <span class="bg-success d-flex
             justify-content-center align-items-center"
             data-bs-toggle="tooltip" data-bs-placement="bottom" title="Collene Medrano" 
             style="height: 40px; width: 40px; border-radius: 50%">
                <p class="m-0 fw-semibold text-light">487</p>
            </span>
            <span class="border border-warning d-flex
             justify-content-center align-items-center" 
             style="height: 40px; width: 40px; border-radius: 50%">
                <p class="m-0 fw-semibold">?</p>
            </span>
            <span class="border border-warning d-flex
             justify-content-center align-items-center" 
             style="height: 40px; width: 40px; border-radius: 50%">
                <p class="m-0 fw-semibold">?</p>
            </span>
            <span class="border border-warning d-flex
             justify-content-center align-items-center" 
             style="height: 40px; width: 40px; border-radius: 50%">
                <p class="m-0 fw-semibold">?</p>
            </span>
        </div>
    </div>
    

</div>
</div>';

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