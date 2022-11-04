<?php

require_once '../Includes/formsdb.php';

// $empRole = $_REQUEST['empRole'];
// $empId = $_REQUEST['empId'];
$inpId = $_REQUEST['sid'];
$output = "";


$insertQuery = "SELECT * FROM leave_info WHERE l_id =:inpId";
$insertStmt = $conn->prepare($insertQuery);
$insertStmt->execute([':inpId' => $inpId]);


if ($insertStmt->rowCount() > 0) {

    while ($rowShow = $insertStmt->fetch()) {
        $l_ename = $rowShow['l_ename'];
        $l_type = $rowShow['l_type'];
        $l_file = $rowShow['l_file'];
        $l_sdate = $rowShow['l_sdate'];
        $l_edate = $rowShow['l_edate'];
        $l_reason = $rowShow['l_reason'];
        $l_status = $rowShow['l_status'];
        $l_duration = $rowShow['l_duration'];

        if ($l_type == 'vleave') {
            $l_type = 'Vacation Leave';

            $output .= "<div class='px-4 py-3'>
        <div class='row '>
        <div class='col-12 my-2'>
            <label for='EmployeeName' class='form-label'>Employee Name</label>
            <span type='text' class='form-control' id='EmployeeName'>" . $l_ename . "</span>
        </div>
        <div class='col-6 my-2'>
            <label for='LeaveType' class='form-label'>Leave Type</label>
            <span type='text' class='form-control' id='LeaveType'>" . $l_type . "</span>
        </div>
        <div class='col-6 my-2'>
            <label for='LeaveType' class='form-label'>Duration(Days)</label>
            <span type='text' class='form-control' id='LeaveType'>" . $l_duration . "</span>
        </div>
        <div class='col-12 my-2'>
            <label for='DateFiled' class='form-label'>Date Filed</label>
            <span type='date' class='form-control' id='DateFiled'>" . $l_file . "</span>
        </div>
        <div class='col-6 my-2'>
            <label for='fromdate' class='form-label'>From</label>
            <span type='date' class='form-control' id='fromdate'>" . $l_sdate . "</span>
        </div>
        <div class='col-6 my-2'>
            <label for='todate' class='form-label'>To</label>
            <span type='date' class='form-control' id='todate'>" . $l_edate . "</span>
        </div>
        <div class='col-12 my-2'>
            <label for='Reason' class='form-label'>Reason</label>
            <span type='date' class='form-control' id='Reason'>" . $l_reason . "</span>
        </div>
        
        <div class='col-12 my-2'>
            <label for='Reason' class='form-label'>Overall Status</label>
            <div class='w-100 d-flex position-relative'>
                <div class ='d-flex ovrl me-1 align-items-center justify-content-center overall-first' id='p1' style='height:30px; width:25%;'>
                <span style='font-size:12px'>Edmon Lazaro</span></div>
                <div class ='d-flex ovrl me-1 align-items-center justify-content-center' id='p2' style='height:30px; width:25%;'>
                <span style='font-size:12px'>Cezar Balisbis</span></div>
                <div class ='d-flex ovrl me-1 align-items-center justify-content-center' id='p3' style='height:30px; width:25%;'>
                <span style='font-size:12px'>Erwilson Matibag</span></div>
                <div class ='d-flex ovrl  align-items-center justify-content-center overall-last' id='p4' style='height:30px; width:25%;'>
                <span style='font-size:12px'>Erwin Tan</span></div>
            </div>
        </div>

        </div>
        </div>
        ";
        } else {
            if ($l_type == 'sleave') {
                $l_type = 'Sick Leave';
            } elseif ($l_type == 'eleave') {
                $l_type = 'Emergency Leave';
            } elseif ($l_type == 'mleave') {
                $l_type = 'Maternity Leave';
            } elseif ($l_type == 'pleave') {
                $l_type = 'Paternity Leave';
            }
            $output .= "<div class='px-4 py-3'>
        <div class='row '>
        <div class='col-12 my-2'>
            <label for='EmployeeName' class='form-label'>Employee Name</label>
            <span type='text' class='form-control' id='EmployeeName'>" . $l_ename . "</span>
        </div>
        <div class='col-6 my-2'>
            <label for='LeaveType' class='form-label'>Leave Type</label>
            <span type='text' class='form-control' id='LeaveType'>" . $l_type . "</span>
        </div>
        <div class='col-6 my-2'>
            <label for='LeaveType' class='form-label'>Duration(Days)</label>
            <span type='text' class='form-control' id='LeaveType'>" . $l_duration . "</span>
        </div>
        <div class='col-12 my-2'>
            <label for='DateFiled' class='form-label'>Date Filed</label>
            <span type='date' class='form-control' id='DateFiled'>" . $l_file . "</span>
        </div>
        <div class='col-6 my-2'>
            <label for='fromdate' class='form-label'>From</label>
            <span type='date' class='form-control' id='fromdate'>" . $l_sdate . "</span>
        </div>
        <div class='col-6 my-2'>
            <label for='todate' class='form-label'>To</label>
            <span type='date' class='form-control' id='todate'>" . $l_edate . "</span>
        </div>
        <div class='col-12 my-2'>
            <label for='Reason' class='form-label'>Reason</label>
            <span type='date' class='form-control' id='Reason'>" . $l_reason . "</span>
        </div>
        <div class='col-12 my-2'>
            <label for='attachment' class='form-label'>Attachment </label>
            <button class='btn btn-warning col-12' id='view-attachment'>View Attachment</button>
        </div>
        <div class='col-12 my-2'>
            <label for='status' class='form-label'>Overall Status</label>
            <div class='w-100 d-flex position-relative'>
                <div class ='d-flex ovrl me-1 align-items-center justify-content-center overall-first' style='height:30px; width:25%;'>
                <span style='font-size:12px'>Edmon Lazaro</span></div>
                <div class ='d-flex ovrl me-1 align-items-center justify-content-center' style='height:30px; width:25%;'>
                <span style='font-size:12px'>Cezar Balisbis</span></div>
                <div class ='d-flex ovrl me-1 align-items-center justify-content-center' style='height:30px; width:25%;'>
                <span style='font-size:12px'>Erwilson Matibag</span></div>
                <div class ='d-flex ovrl  align-items-center justify-content-center overall-last' style='height:30px; width:25%;'>
                <span style='font-size:12px'>Erwin Tan</span></div>
            </div>
        </div>

        </div>
        </div>
        ";
        }
    }
    echo $output;
} else {
    $output = "<tr class='.text-uppercase'><td colspan='12' class='p-5'><h4>No data found</h4></td></tr>";
    echo $output;
}
