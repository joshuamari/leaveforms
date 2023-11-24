<?php

require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';

$inpId = $_REQUEST['sid']; //leave application ID
$approverID = $_REQUEST['empId']; //approver employee ID
$output = ""; //initialize output variable

//query leave application
$empQ = "SELECT * FROM leave_info WHERE l_id =:inpId";
$empStmt = $conn->prepare($empQ);
$empStmt->execute([':inpId' => $inpId]);
$arrEmp = $empStmt->fetchAll();
foreach ($arrEmp as $aEmp) {
    $empID = $aEmp['l_eid']; //get employee number kung sino nagleave
}
//query group
$grpQ = "SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum=:empID";
$grpStmt = $connkdt->prepare($grpQ);
$grpStmt->execute([':empID' => $empID]);
$empGroup = $grpStmt->fetchColumn(); //get group nung nagleave

//getApprovers for each tier
$P1Arr = array();
$P2Arr = array();
$P3Arr = array();
$P4Arr = array();
$P = '';
$statement = '';
$roleQ = "SELECT * FROM formspic WHERE fldEmployeeNum='$empID'";
$roleStmt = $connkdt->query($roleQ);
$arrRole = $roleStmt->fetchAll();
if (count($arrRole) > 0) {
    foreach ($arrRole as $roles) {
        $role = $roles['fldRole'];
    }
    $statement = " AND fldRole>$role";
}
$approversQ = "SELECT * FROM `formspic` WHERE fldGroups LIKE '%$empGroup%' $statement";
$approversStmt = $connkdt->query($approversQ);
$arrApprover = $approversStmt->fetchAll();
if (count($arrApprover) > 0) {
    foreach ($arrApprover as $app) {
        // array_push($approvers,$app['fldEmployeeNum']);
        if ($app['fldRole'] == 1) {
            array_push($P1Arr, $app['fldEmployeeNum']);
        }
        if ($app['fldRole'] == 2) {
            array_push($P2Arr, $app['fldEmployeeNum']);
        }
        if ($app['fldRole'] == 3) {
            array_push($P3Arr, $app['fldEmployeeNum']);
        }
        if ($app['fldRole'] == 4) {
            array_push($P4Arr, $app['fldEmployeeNum']);
        }
    }
} else {
    $P = $kdtPresident;
}

$aCountQ = "SELECT COUNT(DISTINCT fldRole) FROM formspic WHERE fldGroups LIKE '%$empGroup%' $statement";
$aCountStmt = $connkdt->query($aCountQ);
$approverCount = $aCountStmt->fetchColumn();
if ($approverCount == 0) {
    $approverCount = 1;
}
$aWidth = 100 / $approverCount;
//set approver html
$addString = '';
if (count($P1Arr) > 0) {
    $countP1 = 0;
    foreach ($P1Arr as $P1) {
        if ($countP1 == 0) {
            $test = "<span style='font-size:12px'></span>";
            $statQ = "SELECT fldAccept,fldRemarks FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P1'";
            $statStmt = $conn->query($statQ);
            if ($statStmt->rowCount() > 0) {
                $statArr = $statStmt->fetchAll();
                $stat = "";
                $remarks = NULL;
                foreach ($statArr as $statInfo) {
                    $stat = $statInfo['fldAccept'];
                    $remarks = $statInfo['fldRemarks'];
                }
                $p1NameQ = "SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P1'";
                $p1NameStmt = $connkdt->query($p1NameQ);
                $p1Name = $p1NameStmt->fetchColumn();
                switch ($stat) {
                    case "0":
                        $test = "<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width:100%; border-radius: 8px' title='$remarks'>
                        <p class='m-0 text-light'>$p1Name</p>
                    </div>";
                        break;
                    case "1":
                        $test = "<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width:100%; border-radius: 8px' title='Accepted by $P1'>
                        <p class='m-0 text-light'>$p1Name</p>
                    </div>";
                        break;
                }
                $countP1++;
            }
        }
    }
    $addString .= "<div class ='d-flex ovrl  align-items-center justify-content-center overall-last' style='height:30px; width:" . $aWidth . "%;'>
                $test</div>";
}
if (count($P2Arr) > 0) {
    $countP2 = 0;
    foreach ($P2Arr as $P2) {
        if ($countP2 == 0) {
            $test = "<span style='font-size:12px'></span>";
            $statQ = "SELECT fldAccept,fldRemarks FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P2'";
            $statStmt = $conn->query($statQ);
            if ($statStmt->rowCount() > 0) {
                $statArr = $statStmt->fetchAll();
                $stat = "";
                $remarks = NULL;
                foreach ($statArr as $statInfo) {
                    $stat = $statInfo['fldAccept'];
                    $remarks = $statInfo['fldRemarks'];
                }
                $p2NameQ = "SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P2'";
                $p2NameStmt = $connkdt->query($p2NameQ);
                $p2Name = $p2NameStmt->fetchColumn();
                switch ($stat) {
                    case "0":
                        $test = "<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width:100%; border-radius: 8px' title='$remarks'>
                        <p class='m-0 text-light'>$p2Name</p>
                    </div>";
                        break;
                    case "1":
                        $test = "<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width:100%; border-radius: 8px' title='Accepted by $P2'>
                        <p class='m-0 text-light'>$p2Name</p>
                    </div>";
                        break;
                }
                $countP2++;
            }
        }
    }
    $addString .= "<div class ='d-flex ovrl  align-items-center justify-content-center overall-last' style='height:30px; width:" . $aWidth . "%;'>
                $test</div>";
}
if (count($P3Arr) > 0) {
    $countP3 = 0;
    foreach ($P3Arr as $P3) {
        if ($countP3 == 0) {
            $test = "<span style='font-size:12px'></span>";
            $statQ = "SELECT fldAccept,fldRemarks FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P3'";
            $statStmt = $conn->query($statQ);
            if ($statStmt->rowCount() > 0) {
                $statArr = $statStmt->fetchAll();
                $stat = "";
                $remarks = NULL;
                foreach ($statArr as $statInfo) {
                    $stat = $statInfo['fldAccept'];
                    $remarks = $statInfo['fldRemarks'];
                }
                $p3NameQ = "SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P3'";
                $p3NameStmt = $connkdt->query($p3NameQ);
                $p3Name = $p3NameStmt->fetchColumn();
                switch ($stat) {
                    case "0":
                        $test = "<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width:100%; border-radius: 8px' title='$remarks'>
                        <p class='m-0 text-light'>$p3Name</p>
                    </div>";
                        break;
                    case "1":
                        $test = "<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width:100%; border-radius: 8px' title='Accepted by $P3'>
                        <p class='m-0 text-light'>$p3Name</p>
                    </div>";
                        break;
                }
                $countP3++;
            }
        }
    }
    $addString .= "<div class ='d-flex ovrl  align-items-center justify-content-center overall-last' style='height:30px; width:" . $aWidth . "%;'>
                $test</div>";
}
if (count($P4Arr) > 0) {
    $countP4 = 0;
    foreach ($P4Arr as $P4) {
        if ($countP4 == 0) {
            $test = "<span style='font-size:12px'></span>";
            $statQ = "SELECT fldAccept,fldRemarks FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P4'";
            $statStmt = $conn->query($statQ);
            if ($statStmt->rowCount() > 0) {
                $statArr = $statStmt->fetchAll();
                $stat = "";
                $remarks = NULL;
                foreach ($statArr as $statInfo) {
                    $stat = $statInfo['fldAccept'];
                    $remarks = $statInfo['fldRemarks'];
                }
                $p4NameQ = "SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P4'";
                $p4NameStmt = $connkdt->query($p4NameQ);
                $p4Name = $p4NameStmt->fetchColumn();
                switch ($stat) {
                    case "0":
                        $test = "<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width:100%; border-radius: 8px' title='$remarks'>
                        <p class='m-0 text-light'>$p4Name</p>
                    </div>";
                        break;
                    case "1":
                        $test = "<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width:100%; border-radius: 8px' title='Accepted by $P4'>
                        <p class='m-0 text-light'>$p4Name</p>
                    </div>";
                        break;
                }
                $countP4++;
            }
        }
    }
    $addString .= "<div class ='d-flex ovrl  align-items-center justify-content-center overall-last' style='height:30px; width:" . $aWidth . "%;'>
                $test</div>";
}
if (!empty($P)) {

    $test = "<span style='font-size:12px'></span>";
    $statQ = "SELECT fldAccept,fldRemarks FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P'";
    $statStmt = $conn->query($statQ);
    if ($statStmt->rowCount() > 0) {
        $statArr = $statStmt->fetchAll();
        $stat = "";
        $remarks = NULL;
        foreach ($statArr as $statInfo) {
            $stat = $statInfo['fldAccept'];
            $remarks = $statInfo['fldRemarks'];
        }
        $pNameQ = "SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P'";
        $pNameStmt = $connkdt->query($pNameQ);
        $pName = $pNameStmt->fetchColumn();
        switch ($stat) {
            case "0":
                $test = "<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width:100%; border-radius: 8px' title='$remarks'>
                        <p class='m-0 text-light'>$pName</p>
                    </div>";
                break;
            case "1":
                $test = "<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width:100%; border-radius: 8px' title='Accepted by $P'>
                        <p class='m-0 text-light'>$pName</p>
                    </div>";
                break;
        }
    }

    $addString .= "<div class ='d-flex ovrl  align-items-center justify-content-center overall-last' style='height:30px; width:" . $aWidth . "%;'>
                $test</div>";
}
$appDiv = "<div class='col-12 my-2'>
    <label for='status' class='form-label'>Overall Status</label>
    <div class='w-100 d-flex position-relative'>
    $addString
    </div>
    </div>";

$insertQuery = "SELECT * FROM leave_info WHERE l_id =:inpId";
$insertStmt = $conn->prepare($insertQuery);
$insertStmt->execute([':inpId' => $inpId]);




if ($insertStmt->rowCount() > 0) {

    while ($rowShow = $insertStmt->fetch()) {
        $sickDiv = "<div class='col-12 my-2'>
    <label for='attachment' class='form-label'>Attachment </label>
    <button class='btn btn-warning col-12' id='view-attachment'>View Attachment</button>
    </div>";
        $l_id = $rowShow['l_id'];
        $l_eid = $rowShow['l_eid'];
        $l_ename = $rowShow['l_ename'];
        $l_type = $rowShow['l_type'];
        $l_file = $rowShow['l_file'];
        $l_sdate = $rowShow['l_sdate'];
        $l_edate = $rowShow['l_edate'];
        $l_reason = $rowShow['l_reason'];
        $l_dtype = $rowShow['l_dtype'];
        $l_duration = $rowShow['l_duration'];
        $duration = getDuration($l_sdate, $l_edate);
        $lRemain = getLeaveCount($l_eid, $l_type);
        if ($l_dtype != '0') {
            $duration = $l_duration . "($l_dtype)";
        }
        if ($l_type == 'vleave') {
            $l_type = 'Vacation Leave';
            $sickDiv = '';
        }
        if ($l_type == 'sleave') {
            $l_type = 'Sick Leave';
        }
        if ($l_type == 'eleave') {
            $l_type = 'Emergency Leave';
        }
        if ($l_type == 'mleave') {
            $l_type = 'Maternity Leave';
            $sickDiv = '';
        }
        if ($l_type == 'pleave') {
            $l_type = 'Paternity Leave';
        }
        if ($l_type == 'ptbleave') {
            $l_type = 'PTB Leave';
        }
        if ($l_type == 'lleave') {
            $l_type = 'Long Leave';
        }

        $output .= "<div class='px-4 py-3' data-sid=" . $l_id . ">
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
                <label for='LeaveRemain' class='form-label'>Remaining Leave</label>
                <span type='text' class='form-control' id='LeaveRemain'>" . $lRemain . "</span>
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
                <label for='LeaveType' class='form-label'>Duration(Days)</label>
                <span type='text' class='form-control' id='LeaveType'>" . $duration . "</span>
            </div>
            <div class='col-12 my-2'>
                <label for='Reason' class='form-label'>Reason</label>
                <span type='date' class='form-control' id='Reason'>" . $l_reason . "</span>
            </div>
            $sickDiv
            $appDiv
        
            </div>
            </div>
            ";
    }
} else {
    $output = "<tr class='.text-uppercase'><td colspan='12' class='p-5'><h4>No data found</h4></td></tr>";
}
echo $output;
// echo $approverCount;
function getLeaveCount($emp, $typ)
{
    global $conn;
    $lCount = 0;
    $typeCol = '';
    switch ($typ) {
        case "vleave":
            $typeCol = 'lc_vl';
            break;
        case "sleave":
            $typeCol = 'lc_sl';
            break;
        case "eleave":
            $typeCol = 'lc_el';
            break;
        case "mleave":
            $typeCol = 'lc_pml';
            break;
        case "pleave":
            $typeCol = 'lc_pml';
            break;
        case "ptbleave":
            $typeCol = 'lc_ptbl';
            break;
        case "lleave":
            return "N/A";
            break;
    }
    $countQ = "SELECT `$typeCol` FROM leave_confirmation WHERE lc_eid='$emp'";
    $countStmt = $conn->query($countQ);
    $lCount = $countStmt->fetchColumn();
    return $lCount;
}
function isWorkDay($selDate)
{
    global $connkdt;
    $isWorkday = TRUE;
    if (date('N', strtotime($selDate)) >= 6) {
        $isWorkday = FALSE;
    }
    $workDayQ = "SELECT fldHolidayType FROM kdtholiday WHERE fldDate=:selDate AND fldLocation='KDT'";
    $workDayStmt = $connkdt->prepare($workDayQ);
    $workDayStmt->execute([":selDate" => $selDate]);
    $workDayType = $workDayStmt->fetchColumn();
    if ($workDayStmt->rowCount() > 0) {
        if ($workDayType != "2") {
            $isWorkday = FALSE;
        } else {
            $isWorkday = TRUE;
        }
    }
    return $isWorkday;
}
function getDuration($sdate, $edate)
{
    $countDur = 0;
    if (!empty($sdate)) {
        while ($sdate <= $edate) {
            if (isWorkDay($sdate)) {
                $countDur++;
            }
            $sdate = date("Y-m-d", strtotime($sdate . "+1 day"));
        }
    }
    return $countDur;
}
