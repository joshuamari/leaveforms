<?php

require_once '../Includes/formsdb.php';

$eNum= '';
if (isset($_REQUEST['eNum'])) {
    $eNum = $_REQUEST['eNum'];
}
$top = $_REQUEST['top'];
$output = "";
// $today = date('Y-m-d');



if ($top =='1'){
    $insertQuery = "SELECT COUNT(l_type) FROM leave_info WHERE  l_eid<>:eid AND  l_status LIKE '%1_$eNum%'";
}
if ($top =='2'){
    $insertQuery = "SELECT COUNT(l_type) FROM leave_info WHERE  l_eid<>:eid AND  l_status NOT LIKE '%$eNum%'";
}
if ($top =='0'){
    $insertQuery = "SELECT COUNT(l_type) FROM leave_info WHERE  l_eid<>:eid AND  l_status LIKE '%0_$eNum%'";
}
if ($top =='3'){
    $insertQuery = "SELECT COUNT(*) FROM leave_info WHERE  l_eid<>:eid";
}

$insertStmt=$conn->prepare($insertQuery);
$insertStmt->execute([':eid'=>$eNum]);
$output = $insertStmt->fetchColumn();
    echo $output;

?>