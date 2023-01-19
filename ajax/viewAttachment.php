<?php
require_once '../Includes/formsdb.php';

$sid= '';
if (isset($_REQUEST['sid'])) {
    $sid = $_REQUEST['sid'];
}
$output = "Uploads/";

$insertQuery = "SELECT l_attachment,l_eid,l_sdate FROM leave_info WHERE l_id=:dataid ";
$insertStmt=$conn->prepare($insertQuery);
$insertStmt->execute([':dataid'=>$sid]);

if ($insertStmt->rowCount() > 0) {
    while ($rowShow = $insertStmt->fetch()) {
        $attachment = $rowShow['l_attachment'];
        $l_eid=$rowShow['l_eid'];
        $l_sdate=$rowShow['l_sdate'];
        $output .= $l_eid."/".$l_sdate."/".$attachment; 
    }

} 
echo $output;
