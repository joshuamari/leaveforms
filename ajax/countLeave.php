<?php
require_once '../Includes/formsdb.php';
$l_eid =  $_REQUEST['l_eid'];
$counter = $_REQUEST['counter'];
switch ($counter) {
    case 1:
        $newcounter = 'lc_sl';
        break;
    case 2:
        $newcounter = 'lc_vl';
        break;
    case 3:
        $newcounter = 'lc_el';
        break;
    case 4:
        $newcounter = 'lc_pml';
        break;
    case 5:
        $newcounter = 'lc_pml';
        break;
    case 6:
        $newcounter = 'lc_ptbl';
        break;

    case 7:
        die("N/A");
        break;
}



$output = "";

// if ($counter == 1){//SL
//     $insertQuery = "SELECT SUM(l_duration) FROM leave_info WHERE l_eid=:l_eid AND l_type='sleave' AND l_status LIKE '%1_$approvers%'";
// }
// else if ($counter ==2){//VL
//     $insertQuery = "SELECT SUM(l_duration) FROM leave_info WHERE l_eid=:l_eid AND l_type='vleave' AND l_status LIKE '%1_$approvers%'";
// }
// else if ($counter ==3){//EL
//     $insertQuery = "SELECT SUM(l_duration) FROM leave_info WHERE l_eid=:l_eid AND l_type='eleave' AND l_status LIKE '%1_$approvers%'";
// }
// else if ($counter ==4){//ML
//     $insertQuery = "SELECT SUM(l_duration) FROM leave_info WHERE l_eid=:l_eid AND l_type='mleave' AND l_status LIKE ('%1_$approvers%' )";
// }
// else if ($counter ==5){//PL
//     $insertQuery = "SELECT SUM(l_duration) FROM leave_info WHERE l_eid=:l_eid AND l_type='pleave' AND l_status LIKE '%1_$approvers%'";
// }

$insertQuery = "SELECT `$newcounter` FROM leave_confirmation WHERE lc_eid=:l_eid";





$insertStmt = $conn->prepare($insertQuery);
$insertStmt->execute([':l_eid' => $l_eid]);
$output = $insertStmt->fetchColumn();
echo $output;
