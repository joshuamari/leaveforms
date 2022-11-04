<?php
require_once '../Includes/formsdb.php';
$l_eid =  $_REQUEST['l_eid'];
$counter = $_REQUEST['counter'];
$approvers = $_REQUEST['approvers'];

$output = "";

if ($counter == 1){//SL
    $insertQuery = "SELECT COUNT(*) FROM leave_info WHERE l_eid=:l_eid AND l_type='sleave' AND l_status LIKE '%1_$approvers%'";
}
else if ($counter ==2){//VL
    $insertQuery = "SELECT SUM(l_duration) FROM leave_info WHERE l_eid=:l_eid AND l_type='vleave' AND l_status LIKE '%1_$approvers%'";
}
else if ($counter ==3){//EL
    $insertQuery = "SELECT COUNT(* ) FROM leave_info WHERE l_eid=:l_eid AND l_type='eleave' AND l_status LIKE '%1_$approvers%'";
}
else if ($counter ==4){//ML
    $insertQuery = "SELECT COUNT(* ) FROM leave_info WHERE l_eid=:l_eid AND l_type='mleave' AND l_status LIKE '%1_$approvers%'";
}
else if ($counter ==5){//PL
    $insertQuery = "SELECT COUNT(* ) FROM leave_info WHERE l_eid=:l_eid AND l_type='pleave' AND l_status LIKE '%1_$approvers%'";
}


$insertStmt=$conn->prepare($insertQuery);
$insertStmt->execute([':l_eid'=>$l_eid]);
$output = $insertStmt->fetchColumn();
    echo $output;
?>