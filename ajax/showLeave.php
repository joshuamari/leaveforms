<?php
require_once '../Includes/formsdb.php';

// $selLeave =  $_REQUEST['selLeave'];
// $sDate =  $_REQUEST['sDate'];
// $eDate =  $_REQUEST['eDate'];
$sort= '';
if (isset($_REQUEST['sort'])) {
    $sort = $_REQUEST['sort'];
}
$eid = '';
if (isset($_REQUEST['eid'])) {
    $eid = $_REQUEST['eid'];
}
$empGroup = '';
if (isset($_REQUEST['empGroup'])) {
    $empGroup = $_REQUEST['empGroup'];
}
$approvers = '';
if (isset($_REQUEST['approvers'])) {
    $approvers = $_REQUEST['approvers'];
}
$leave = '';
$leaveStmt='';
if (isset($_REQUEST['leave'])) {
    $leave = $_REQUEST['leave'];
    if ($leave != 'all'){
        $leaveStmt = "AND l_type='$leave'";
    }
}
$output = "";
$sortdate = 'DESC';
if($sort == 1){
    $sortdate = 'ASC';
}

$insertQuery = "SELECT * FROM leave_info WHERE l_eid=:eid $leaveStmt ORDER BY l_file $sortdate";
$insertStmt=$conn->prepare($insertQuery);
$insertStmt->execute([':eid'=>$eid]);

if ($insertStmt->rowCount() > 0) {
    while ($rowShow = $insertStmt->fetch()) {
        $l_id = $rowShow['l_id'];
        $l_type = $rowShow['l_type'];
        $l_sdate = $rowShow['l_sdate'];
        $l_edate = $rowShow['l_edate'];
        $l_duration = $rowShow['l_duration'];
        $l_reason = $rowShow['l_reason'];
        $todate = $rowShow['l_file'];
        $l_status = $rowShow['l_status'];
        $l_remarks = $rowShow['l_remarks'];

        if($l_remarks==NULL){
            $l_remarks = "Waiting for Confirmation";
        }
        else if($l_remarks==1){
            $l_remarks = "Confirmed";
        }
        else{
            $l_remarks = "Cancelled: ".$l_remarks;
        }
        $status ="";



        if ($l_type == 'vleave'){
            $l_type = 'Vacation Leave';
        }
        elseif ($l_type == 'sleave'){
            $l_type = 'Sick Leave';
        }
        elseif ($l_type == 'eleave'){
            $l_type = 'Emergency Leave';
        }
        elseif ($l_type == 'mleave'){
            $l_type = 'Maternity Leave';
        }
        elseif ($l_type == 'pleave'){
            $l_type = 'Paternity Leave';
        }
        elseif ($l_type == 'sleave'){
            $l_type = 'Sick Leave';
        }
        $status = "<span class='badge bg-warning' data-sid='$l_id'>Pending</span>";
        
        if(!empty($l_status)){
            // if(strpos($l_status,"1_$approvers")){
            //     $status ="<span class='badge bg-success' data-sid='$l_id'>Accepted</span>";
            // }
            // if(strpos($l_status,"0_$approvers")){
            //     $status = "<span class='badge bg-danger' data-sid='$l_id'>Rejected</span>";
            // } 
            // if(substr_count($l_status,"1_")>=2){
            if(strpos($l_status,"1_$approvers")){
                $status ="<span class='badge bg-success' data-sid='$l_id'>Accepted</span>";
                if(strpos($l_status,"0_$approvers")){
                $status = "<span class='badge bg-danger' data-sid='$l_id'>Rejected</span>";
                } 
            }   
            // if(substr_count($l_status,"0_")>2){
            if(strpos($l_status,"0_$approvers")){
                $status = "<span class='badge bg-danger' data-sid='$l_id'>Rejected</span>";
            } 
        }
        
        $output .= "<tr><td>" . $l_type . "</td><td>". $todate ."</td><td>" . $l_duration . "</td><td>" . $l_sdate . "</td><td>" . $l_edate . "</td><td>" . $l_reason . "</td>
        <td>".$status."</td><td>".$l_remarks."</td>
        </tr>";
    }
} else {
    $output = "<tr class='.text-uppercase'><td colspan='12' class='p-5'><h4>No data found</h4></td></tr>";
}
echo $output;
