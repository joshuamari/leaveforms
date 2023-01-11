<?php
#region require Database Connetions
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region Initialize Variables
#endregion
$inpId = $_REQUEST['inpID']; //leave application ID
$empID = $_REQUEST['empID'];//approver employee ID
$output = "";//initialize output variable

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
    //set approver html
    $addString='';
    if(count($P1Arr)>0){
        $countP1=0;
        foreach($P1Arr AS $P1){
            if($countP1==0){
                $test='<div
                class="border border-warning d-flex justify-content-center align-items-center"
                style="height: 35px; width: 300px; border-radius: 8px"
              >
              <p class="m-0 fw-semibold fs-5">?</p>
              </div>';
                // $checkQ="SELECT * FROM leave_info WHERE l_status LIKE '%1_$P1%' AND l_id='$inpId'";
                // $checkStmt=$conn->query($checkQ);
                // if($checkStmt->rowCount()>0){
                //     $p1NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P1'";
                //     $p1NameStmt=$connkdt->query($p1NameQ);
                //     $p1Name=$p1NameStmt->fetchColumn();
                //     $test="<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Accepted by $P1'>
                //     <p class='m-0 text-light'>$p1Name</p>
                //   </div>";
                //     $countP1++;
                // }
                // $denyQ="SELECT * FROM leave_info WHERE l_status LIKE '%0_$P1%' AND l_id='$inpId'";
                // $denyStmt=$conn->query($denyQ);
                // if($denyStmt->rowCount()>0){
                //     $p1NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P1'";
                //     $p1NameStmt=$connkdt->query($p1NameQ);
                //     $p1Name=$p1NameStmt->fetchColumn();
                //     $test="<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Rejected by $P1'>
                //     <p class='m-0 text-light'>$p1Name</p>
                //   </div>";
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
        $addString.=$test;
    }
    if(count($P2Arr)>0){
        $countP2=0;
        foreach($P2Arr AS $P2){
            if($countP2==0){
                $test='<div
                class="border border-warning d-flex justify-content-center align-items-center"
                style="height: 35px; width: 300px; border-radius: 8px"
              >
              <p class="m-0 fw-semibold fs-5">?</p>
              </div>';
                // $checkQ="SELECT * FROM leave_info WHERE l_status LIKE '%1_$P2%' AND l_id='$inpId'";
                // $checkStmt=$conn->query($checkQ);
                // if($checkStmt->rowCount()>0){
                //     $p2NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P2'";
                //     $p2NameStmt=$connkdt->query($p2NameQ);
                //     $p2Name=$p2NameStmt->fetchColumn();
                //     $test="<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Accepted by $P2'>
                //     <p class='m-0 text-light'>$p2Name</p>
                //   </div>";
                //     $countP2++;
                // }
                // $denyQ="SELECT * FROM leave_info WHERE l_status LIKE '%0_$P2%' AND l_id='$inpId'";
                // $denyStmt=$conn->query($denyQ);
                // if($denyStmt->rowCount()>0){
                //     $p2NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P2'";
                //     $p2NameStmt=$connkdt->query($p2NameQ);
                //     $p2Name=$p2NameStmt->fetchColumn();
                //     $test="<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px'' title='Rejected by $P2'>
                //     <p class='m-0 text-light'>$p2Name</p>
                //   </div>";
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
        $addString.=$test;
    }
    if(count($P3Arr)>0){
        $countP3=0;
        foreach($P3Arr AS $P3){
            if($countP3==0){
                $test='<div
                class="border border-warning d-flex justify-content-center align-items-center"
                style="height: 35px; width: 300px; border-radius: 8px"
              >
              <p class="m-0 fw-semibold fs-5">?</p>
              </div>';
                // $checkQ="SELECT * FROM leave_info WHERE l_status LIKE '%1_$P3%' AND l_id='$inpId'";
                // $checkQ = <<<EOD
                // SELECT * FROM leave_info WHERE l_status LIKE '%1_$P3"%' AND l_id='$inpId'
                // EOD;
                // $checkStmt=$conn->query($checkQ);
                // if($checkStmt->rowCount()>0){
                //     $p3NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P3'";
                //     $p3NameStmt=$connkdt->query($p3NameQ);
                //     $p3Name=$p3NameStmt->fetchColumn();
                //     $test="<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Accepted by $P3'>
                //     <p class='m-0 text-light'>$p3Name</p>
                //   </div>";
                //     $countP3++;
                // }
                // $denyQ="SELECT * FROM leave_info WHERE l_status LIKE '%0_$P3%' AND l_id='$inpId'";
                // $denyStmt=$conn->query($denyQ);
                // if($denyStmt->rowCount()>0){
                //     $p3NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P3'";
                //     $p3NameStmt=$connkdt->query($p3NameQ);
                //     $p3Name=$p3NameStmt->fetchColumn();
                //     $test="<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Rejected by $P3'>
                //     <p class='m-0 text-light'>$p3Name</p>
                //   </div>";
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
        $addString.=$test;
    }
    if(count($P4Arr)>0){
        $countP4=0;
        foreach($P4Arr AS $P4){
            if($countP4==0){
                $test='<div
                class="border border-warning d-flex justify-content-center align-items-center"
                style="height: 35px; width: 300px; border-radius: 8px"
              >
              <p class="m-0 fw-semibold fs-5">?</p>
              </div>';
                // $checkQ="SELECT * FROM leave_info WHERE l_status LIKE '%1_$P4%' AND l_id='$inpId'";
                // $checkStmt=$conn->query($checkQ);
                // if($checkStmt->rowCount()>0){
                //     $p4NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P4'";
                //     $p4NameStmt=$connkdt->query($p4NameQ);
                //     $p4Name=$p4NameStmt->fetchColumn();
                //     $test="<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Accepted by $P4'>
                //     <p class='m-0  text-light'>$p4Name</p>
                //   </div>";
                //     $countP4++;
                // }
                // $denyQ="SELECT * FROM leave_info WHERE l_status LIKE '%0_$P4%' AND l_id='$inpId'";
                // $denyStmt=$conn->query($denyQ);
                // if($denyStmt->rowCount()>0){
                //     $p4NameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P4'";
                //     $p4NameStmt=$connkdt->query($p4NameQ);
                //     $p4Name=$p4NameStmt->fetchColumn();
                //     $test="<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Rejected by $P4'>
                //     <p class='m-0 text-light'>$p4Name</p>
                //   </div>";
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
        $addString.=$test;
    }
    if(!empty($P)){
        $test=`<div
                class="border border-warning d-flex justify-content-center align-items-center"
                style='height: 35px; width: 300px; border-radius: 8px'
              >
              <p class="m-0 fw-semibold fs-5">?</p>
              </div>`;
        // $checkQ="SELECT * FROM leave_info WHERE l_status LIKE '%1_$P%' AND l_id='$inpId'";
        // $checkStmt=$conn->query($checkQ);
        // if($checkStmt->rowCount()>0){
        //     $pNameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P'";
        //     $pNameStmt=$connkdt->query($pNameQ);
        //     $pName=$pNameStmt->fetchColumn();
        //     $test="<div class='bg-success d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Accepted by $P'>
        //             <p class='m-0 text-light'>$pName</p>
        //           </div>";
        
        // }
        // $denyQ="SELECT * FROM leave_info WHERE l_status LIKE '%0_$P%' AND l_id='$inpId'";
        // $denyStmt=$conn->query($denyQ);
        // if($denyStmt->rowCount()>0){
        //     $pNameQ="SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P'";
        //     $pNameStmt=$connkdt->query($pNameQ);
        //     $pName=$pNameStmt->fetchColumn();
        //     $test="<div class='bg-danger d-flex justify-content-center align-items-center' style='height: 35px; width: 300px; border-radius: 8px' title='Rejected by $P'>
        //             <p class='m-0 text-light'>$pName</p>
        //           </div>";
        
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

    $addString.=$test;    
    }
    
    echo $addString;
    // echo $approverCount;

?>