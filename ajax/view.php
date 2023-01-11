<?php

    require_once '../Includes/formsdb.php';
    require_once '../Includes/dbconnectkdtph.php';
    
    $inpId = $_REQUEST['sid']; //leave application ID
    $approverID = $_REQUEST['empId'];//approver employee ID
    $output = "";//initialize output variable
    
    //query leave application
    $empQ="SELECT * FROM leave_info WHERE l_id =:inpId";
    $empStmt = $conn->prepare($empQ);
    $empStmt->execute([':inpId' => $inpId]);
    $arrEmp=$empStmt->fetchAll();
    foreach($arrEmp AS $aEmp){
        $empID=$aEmp['l_eid'];//get employee number kung sino nagleave
    }
    //query group
    $grpQ="SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum=:empID";
    $grpStmt = $connkdt->prepare($grpQ);
    $grpStmt->execute([':empID' => $empID]);
    $empGroup=$grpStmt->fetchColumn();//get group nung nagleave
    
    //getApprovers for each tier
    $P1Arr=array();
    $P2Arr=array();
    $P3Arr=array();
    $P4Arr=array();
    $P='';
    $statement='';
    $roleQ="SELECT * FROM formspic WHERE fldEmployeeNum='$empID'";
    $roleStmt=$connkdt->query($roleQ);
    $arrRole=$roleStmt->fetchAll();
    if(count($arrRole)>0){
        foreach($arrRole as $roles){
            $role=$roles['fldRole'];
        }
        $statement=" AND fldRole>$role";
    }
    $approversQ="SELECT * FROM `formspic` WHERE fldGroups LIKE '%$empGroup%' $statement";
    $approversStmt=$connkdt->query($approversQ);
    $arrApprover=$approversStmt->fetchAll();
    if(count($arrApprover)>0){
        foreach($arrApprover as $app){
            // array_push($approvers,$app['fldEmployeeNum']);
            if($app['fldRole']==1){
                array_push($P1Arr,$app['fldEmployeeNum']);
            }
            if($app['fldRole']==2){
                array_push($P2Arr,$app['fldEmployeeNum']);
            }
            if($app['fldRole']==3){
                array_push($P3Arr,$app['fldEmployeeNum']);
            }
            if($app['fldRole']==4){
                array_push($P4Arr,$app['fldEmployeeNum']);
            }
        }
    }
    else{
        $P=$kdtPresident;
    }
    
    $aCountQ="SELECT COUNT(DISTINCT fldRole) FROM formspic WHERE fldGroups LIKE '%$empGroup%' $statement";
    $aCountStmt=$connkdt->query($aCountQ);
    $approverCount=$aCountStmt->fetchColumn();
    if($approverCount==0){
        $approverCount=1;
    }
    $aWidth=100/$approverCount;
    //set approver html
    $addString='';
    if(count($P1Arr)>0){
        $countP1=0;
        foreach($P1Arr AS $P1){
            if($countP1==0){
                $test="<span style='font-size:12px'></span>";
                // $checkQ="SELECT * FROM leave_info WHERE l_status LIKE '%1_$P1%' AND l_id='$inpId'";
                // $checkQ="SELECT * FROM leave_accept WHERE fldAccept = 1 AND fldEmployeeNum='$P1' AND fldLeaveID='$inpId'";
                // $checkStmt=$conn->query($checkQ);
                // if($checkStmt->rowCount()>0){
                //     $p1NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P1'";
                //     $p1NameStmt=$connkdt->query($p1NameQ);
                //     $p1Name=$p1NameStmt->fetchColumn();
                //     $test="<span class='ovrl d-flex justify-content-center align-items-center' style='font-size:12px;background:green; width:100%; height:100%;'
                //     data-bs-toggle='tooltip' data-bs-placement='top' title='$P1'> $p1Name</span>";
                //     $countP1++;
                // }
                // $denyQ="SELECT * FROM leave_info WHERE l_status LIKE '%0_$P1%' AND l_id='$inpId'";
                // $denyStmt=$conn->query($denyQ);
                // if($denyStmt->rowCount()>0){
                //     $p1NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P1'";
                //     $p1NameStmt=$connkdt->query($p1NameQ);
                //     $p1Name=$p1NameStmt->fetchColumn();
                //     $test="<span class='ovrl d-flex justify-content-center align-items-center' style='font-size:12px;background:red; width:100%; height:100%;'
                //     data-bs-toggle='tooltip' data-bs-placement='top' title='$P1'>$p1Name</span>";
                //     $countP1++;
                // }
                $statQ="SELECT fldAccept,fldRemarks FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P1'";
                $statStmt=$conn->query($statQ);
                if($statStmt->rowCount()>0){
                    $statArr=$statStmt->fetchAll();
                    $stat="";
                    $remarks=NULL;
                    foreach($statArr AS $statInfo){
                        $stat=$statInfo['fldAccept'];
                        $remarks=$statInfo['fldRemarks'];
                    }
                    $p1NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P1'";
                    $p1NameStmt=$connkdt->query($p1NameQ);
                    $p1Name=$p1NameStmt->fetchColumn();
                    switch($stat){
                        case "0":
                            $test="<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='$remarks'>
                        <p class='m-0 text-light'>$p1Name</p>
                    </div>";
                            break;
                        case "1":
                            $test="<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Accepted by $P1'>
                        <p class='m-0 text-light'>$p1Name</p>
                    </div>";
                            break;
                    }
                    $countP1++;
                }
            }
        }
        $addString.="<div class ='d-flex ovrl  align-items-center justify-content-center overall-last' style='height:30px; width:".$aWidth."%;'>
                $test</div>";
    }
    if(count($P2Arr)>0){
        $countP2=0;
        foreach($P2Arr AS $P2){
            if($countP2==0){
                $test="<span style='font-size:12px'></span>";
                // $checkQ="SELECT * FROM leave_info WHERE l_status LIKE '%1_$P2%' AND l_id='$inpId'";
                // $checkQ="SELECT * FROM leave_accept WHERE fldAccept = 1 AND fldEmployeeNum='$P2' AND fldLeaveID='$inpId'";
                // $checkStmt=$conn->query($checkQ);
                // if($checkStmt->rowCount()>0){
                //     $p2NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P2'";
                //     $p2NameStmt=$connkdt->query($p2NameQ);
                //     $p2Name=$p2NameStmt->fetchColumn();
                //     $test="<span class='ovrl d-flex justify-content-center align-items-center' style='font-size:12px;background:green; width:100%; height:100%;'
                //     data-bs-toggle='tooltip' data-bs-placement='top' title='$P2'>$p2Name</span>";
                //     $countP2++;
                // }
                // $denyQ="SELECT * FROM leave_info WHERE l_status LIKE '%0_$P2%' AND l_id='$inpId'";
                // $denyStmt=$conn->query($denyQ);
                // if($denyStmt->rowCount()>0){
                //     $p2NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P2'";
                //     $p2NameStmt=$connkdt->query($p2NameQ);
                //     $p2Name=$p2NameStmt->fetchColumn();
                //     $test="<span class='ovrl d-flex justify-content-center align-items-center' style='font-size:12px;background:red; width:100%; height:100%;'
                //     data-bs-toggle='tooltip' data-bs-placement='top' title='$P2'>$p2Name</span>";
                //     $countP2++;
                // }
                $statQ="SELECT fldAccept FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P2'";
                $statStmt=$conn->query($statQ);
                if($statStmt->rowCount()>0){
                    $stat=$statStmt->fetchColumn();
                    $p2NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P2'";
                    $p2NameStmt=$connkdt->query($p2NameQ);
                    $p2Name=$p2NameStmt->fetchColumn();
                    switch($stat){
                        case "0":
                            $test="<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Rejected by $P2'>
                        <p class='m-0 text-light'>$p2Name</p>
                    </div>";
                            break;
                        case "1":
                            $test="<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Accepted by $P2'>
                        <p class='m-0 text-light'>$p2Name</p>
                    </div>";
                            break;
                    }
                    $countP2++;
                }
            }
        }
        $addString.="<div class ='d-flex ovrl  align-items-center justify-content-center overall-last' style='height:30px; width:".$aWidth."%;'>
                $test</div>";
    }
    if(count($P3Arr)>0){
        $countP3=0;
        foreach($P3Arr AS $P3){
            if($countP3==0){
                $test="<span style='font-size:12px'></span>";
                // $checkQ="SELECT * FROM leave_info WHERE l_status LIKE '%1_$P3%' AND l_id='$inpId'";
                // $checkQ = <<<EOD
                // SELECT * FROM leave_info WHERE l_status LIKE '%1_$P3"%' AND l_id='$inpId'
                // EOD;
                // $checkQ="SELECT * FROM leave_accept WHERE fldAccept = 1 AND fldEmployeeNum='$P3' AND fldLeaveID='$inpId'";
                // $checkStmt=$conn->query($checkQ);
                // if($checkStmt->rowCount()>0){
                //     $p3NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P3'";
                //     $p3NameStmt=$connkdt->query($p3NameQ);
                //     $p3Name=$p3NameStmt->fetchColumn();
                //     $test="<span class='ovrl d-flex justify-content-center align-items-center' style='font-size:12px;background:green; width:100%; height:100%;'
                //     data-bs-toggle='tooltip' data-bs-placement='top' title='$P3'>$p3Name</span>";
                //     $countP3++;
                // }
                // $denyQ="SELECT * FROM leave_info WHERE l_status LIKE '%0_$P3%' AND l_id='$inpId'";
                // $denyStmt=$conn->query($denyQ);
                // if($denyStmt->rowCount()>0){
                //     $p3NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P3'";
                //     $p3NameStmt=$connkdt->query($p3NameQ);
                //     $p3Name=$p3NameStmt->fetchColumn();
                //     $test="<span class='ovrl d-flex justify-content-center align-items-center' style='font-size:12px;background:red; width:100%; height:100%;'
                //     data-bs-toggle='tooltip' data-bs-placement='top' title='$P3'>$p3Name</span>";
                //     $countP3++;
                // }
                $statQ="SELECT fldAccept FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P3'";
                $statStmt=$conn->query($statQ);
                if($statStmt->rowCount()>0){
                    $stat=$statStmt->fetchColumn();
                    $p3NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P3'";
                    $p3NameStmt=$connkdt->query($p3NameQ);
                    $p3Name=$p3NameStmt->fetchColumn();
                    switch($stat){
                        case "0":
                            $test="<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Rejected by $P3'>
                        <p class='m-0 text-light'>$p3Name</p>
                    </div>";
                            break;
                        case "1":
                            $test="<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Accepted by $P3'>
                        <p class='m-0 text-light'>$p3Name</p>
                    </div>";
                            break;
                    }
                    $countP3++;
                }
            }
        }
        $addString.="<div class ='d-flex ovrl  align-items-center justify-content-center overall-last' style='height:30px; width:".$aWidth."%;'>
                $test</div>";
    }
    if(count($P4Arr)>0){
        $countP4=0;
        foreach($P4Arr AS $P4){
            if($countP4==0){
                $test="<span style='font-size:12px'></span>";
                // $checkQ="SELECT * FROM leave_info WHERE l_status LIKE '%1_$P4%' AND l_id='$inpId'";
                // $checkQ="SELECT * FROM leave_accept WHERE fldAccept = 1 AND fldEmployeeNum='$P4' AND fldLeaveID='$inpId'";
                // $checkStmt=$conn->query($checkQ);
                // if($checkStmt->rowCount()>0){
                //     $p4NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P4'";
                //     $p4NameStmt=$connkdt->query($p4NameQ);
                //     $p4Name=$p4NameStmt->fetchColumn();
                //     $test="<span class='ovrl d-flex justify-content-center align-items-center' style='font-size:12px;background:green; width:100%; height:100%;'
                //     data-bs-toggle='tooltip' data-bs-placement='top' title='$P4'>$p4Name</span>";
                //     $countP4++;
                // }
                // $denyQ="SELECT * FROM leave_info WHERE l_status LIKE '%0_$P4%' AND l_id='$inpId'";
                // $denyStmt=$conn->query($denyQ);
                // if($denyStmt->rowCount()>0){
                //     $p4NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P4'";
                //     $p4NameStmt=$connkdt->query($p4NameQ);
                //     $p4Name=$p4NameStmt->fetchColumn();
                //     $test="<span class='ovrl d-flex justify-content-center align-items-center' style='font-size:12px;background:red; width:100%; height:100%;'
                //     data-bs-toggle='tooltip' data-bs-placement='top' title='$P4'>$p4Name</span>";
                //     $countP4++;
                // }
                $statQ="SELECT fldAccept FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P4'";
                $statStmt=$conn->query($statQ);
                if($statStmt->rowCount()>0){
                    $stat=$statStmt->fetchColumn();
                    $p4NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P4'";
                    $p4NameStmt=$connkdt->query($p4NameQ);
                    $p4Name=$p4NameStmt->fetchColumn();
                    switch($stat){
                        case "0":
                            $test="<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Rejected by $P4'>
                        <p class='m-0 text-light'>$p4Name</p>
                    </div>";
                            break;
                        case "1":
                            $test="<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Accepted by $P4'>
                        <p class='m-0 text-light'>$p4Name</p>
                    </div>";
                            break;
                    }
                    $countP4++;
                }
            }
        }
        $addString.="<div class ='d-flex ovrl  align-items-center justify-content-center overall-last' style='height:30px; width:".$aWidth."%;'>
                $test</div>";
    }
    if(!empty($P)){
    
                $test="<span style='font-size:12px'></span>";
                // $checkQ="SELECT * FROM leave_info WHERE l_status LIKE '%1_$P%' AND l_id='$inpId'";
                // $checkStmt=$conn->query($checkQ);
                // if($checkStmt->rowCount()>0){
                //     $pNameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P'";
                //     $pNameStmt=$connkdt->query($pNameQ);
                //     $pName=$pNameStmt->fetchColumn();
                //     $test="<span class='ovrl d-flex justify-content-center align-items-center' style='font-size:12px;background:green; width:100%; height:100%;'
                //     data-bs-toggle='tooltip' data-bs-placement='top' title='$empID'>$pNameQ</span>";
                
                // }
                // $denyQ="SELECT * FROM leave_info WHERE l_status LIKE '%0_$P%' AND l_id='$inpId'";
                // $denyStmt=$conn->query($denyQ);
                // if($denyStmt->rowCount()>0){
                //     $pNameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P'";
                //     $pNameStmt=$connkdt->query($pNameQ);
                //     $pName=$pNameStmt->fetchColumn();
                //     $test="<span class='ovrl d-flex justify-content-center align-items-center' style='font-size:12px;background:red; width:100%; height:100%;' 
                //     data-bs-toggle='tooltip' data-bs-placement='top' title='$empID'>$pNameQ</span>";
                
                // }
                $statQ="SELECT fldAccept FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P'";
                $statStmt=$conn->query($statQ);
                if($statStmt->rowCount()>0){
                    $stat=$statStmt->fetchColumn();
                    $pNameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P'";
                    $pNameStmt=$connkdt->query($pNameQ);
                    $pName=$pNameStmt->fetchColumn();
                    switch($stat){
                        case "0":
                            $test="<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Rejected by $P'>
                        <p class='m-0 text-light'>$pName</p>
                    </div>";
                            break;
                        case "1":
                            $test="<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Accepted by $P'>
                        <p class='m-0 text-light'>$pName</p>
                    </div>";
                            break;
                    }
                }
            
        $addString.="<div class ='d-flex ovrl  align-items-center justify-content-center overall-last' style='height:30px; width:".$aWidth."%;'>
                $test</div>";    
    }
    $appDiv="<div class='col-12 my-2'>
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
            $sickDiv="<div class='col-12 my-2'>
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
            $l_status = $rowShow['l_status'];
            $l_duration = $rowShow['l_duration'];
            if($l_type == 'vleave'){
                $l_type = 'Vacation Leave';
                $sickDiv='';
            }
             if($l_type == 'sleave') {
                $l_type = 'Sick Leave';
            } if($l_type == 'eleave') {
                $l_type = 'Emergency Leave';
            } if ($l_type == 'mleave') {
                $l_type = 'Maternity Leave';
                $sickDiv='';
            } if ($l_type == 'pleave') {
                $l_type = 'Paternity Leave';
            }
            
                $output .= "<div class='px-4 py-3' data-sid=".$l_id.">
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

?>