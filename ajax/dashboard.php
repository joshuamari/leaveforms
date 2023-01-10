<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Set Timezone
date_default_timezone_set('Asia/Manila');
#endregion
#region Initizalize Variables
$eNum= '';
if (isset($_REQUEST['eNum'])) {
    $eNum = $_REQUEST['eNum'];
}

$datefilter='';
$dateF= '';
if (isset($_REQUEST['dateF'])) {
    $dateF = $_REQUEST['dateF'];
    if ($dateF != ''){
        $datefilter = "AND l_sdate LIKE '%$dateF%'";
    }
}
$card = 'all';
if (isset($_REQUEST['card'])) {
    $card = $_REQUEST['card'];
}
$statusStatement='';
switch ($card){
    case "pending":
        // $statusStatement=" AND l_status NOT LIKE '%$eNum%'"; 
        $statusStatement = <<<EOD
        AND l_status NOT LIKE '%$eNum"%'
        EOD;
        break;
    case "accepted":
        // $statusStatement=" AND l_status LIKE '%1_$eNum%'"; 
        $statusStatement = <<<EOD
        AND l_status LIKE '%1_$eNum"%'
        EOD;
        break;
    case "rejected":
        // $statusStatement=" AND l_status LIKE '%0_$eNum%'"; 
        $statusStatement = <<<EOD
        AND l_status LIKE '%0_$eNum"%'
        EOD;
        break;
}
// $sort= '';
// if (isset($_REQUEST['sort'])) {
//     $sort = $_REQUEST['sort'];
// }
$sort1= '';
if (isset($_REQUEST['sort1'])) {
    $sort1 = $_REQUEST['sort1'];
}
$process= 'left';
if (isset($_REQUEST['process'])) {
    $process = $_REQUEST['process'];
}
$process= 'left';
if (isset($_REQUEST['process'])) {
    $process = $_REQUEST['process'];
}
$empRole= '';
if (isset($_REQUEST['empRole'])) {
    $empRole = $_REQUEST['empRole'];
}
$groupsKo=array();
$myGroups="(";
$myGroupsQ="SELECT fldGroups FROM formspic WHERE fldEmployeeNum='$eNum'";
$myGroupsStmt=$connkdt->query($myGroupsQ);
if($myGroupsStmt->rowCount()>0){
    $myGroupsSerial=$myGroupsStmt->fetchColumn();
$groupsKo=unserialize($myGroupsSerial);

foreach($groupsKo AS $grps){
    $myGroups.="'".$grps."',";
}
$myGroups=rtrim($myGroups,',');
$myGroups.=")";
}

$dbList="(";
if($eNum==$kdtPresident){
    $mgaSMQ="SELECT * FROM formspic WHERE fldRole=4";
    $mgaSMStmt=$connkdt->query($mgaSMQ);
    $arrMgaSM=$mgaSMStmt->fetchAll();
    foreach($arrMgaSM AS $mgaSM){
        $dbList.="'".$mgaSM['fldEmployeeNum']."',";
    }
}
else{
    $mgaEmpQ="SELECT * FROM emp_prof WHERE fldEmployeeNum NOT IN (SELECT fldEmployeeNum FROM formspic WHERE fldRole>='$empRole') AND fldGroup IN $myGroups";
    $mgaEmpStmt=$connkdt->query($mgaEmpQ);
    $mgaEmpArr=$mgaEmpStmt->fetchAll();
    foreach($mgaEmpArr AS $mgaEmp){
        $dbList.="'".$mgaEmp['fldEmployeeNum']."',";
    }
}
$dbList=rtrim($dbList,",");
$dbList.=")";

$search = '';
if (isset($_REQUEST['search'])) {
    $search = $_REQUEST['search'];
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
$today = date('Y-m-d');

// $sortdate = 'DESC';
// if($sort == 1){
//     $sortdate = 'ASC';
// }
$sortdate1 = 'DESC';
if($sort1 == 1){
    $sortdate1 = 'ASC';
}
#endregion
#region main dashboard
if($process=="left"){
    $insertQuery = "SELECT * FROM leave_info WHERE l_ename LIKE :search $leaveStmt
     $statusStatement $datefilter AND l_eid IN $dbList ORDER BY l_sdate $sortdate1";
    $insertStmt=$conn->prepare($insertQuery);
    $insertStmt->execute([':search'=>'%'.$search.'%']);
    $arr = $insertStmt->fetchAll();
    if ($insertStmt->rowCount() > 0) {

        foreach($arr as $entries) {
            $l_id = $entries['l_id'];
            $l_ename = $entries['l_ename'];
            $l_type =$entries['l_type'];
            $l_file = $entries['l_file'];
            $l_sdate = $entries['l_sdate'];
            $l_status = $entries['l_status'];
            $l_duration = $entries['l_duration'];
            


            $status = "<span class='badge bg-warning'>Pending</span>";
            if(!empty($l_status)){
                $arrStatus=unserialize($l_status);
                if(in_array("0_$eNum",$arrStatus)){
                    $status = "<span class='badge bg-danger'>Rejected</span>";
                }
                if(in_array("1_$eNum",$arrStatus)){
                    $status = "<span class='badge bg-success'>Accepted</span>";
                }
            }
            $disableAccept='';
            $disableReject='';
            
            if(strpos($status,"Accepted")>-1){
                $disableAccept='disabled';
            }
            if(strpos($status,"Rejected")>-1){
                $disableReject='disabled';
            }

            

            if($l_type == 'vleave') {
                $l_type = 'Vacation Leave';
            }
            if($l_type == 'sleave') {
                $l_type = 'Sick Leave';
            }
            if($l_type == 'eleave') {
                $l_type = 'Emergency Leave';
            }
            if($l_type == 'mleave') {
               $l_type = 'Maternity Leave';
            }
            if($l_type == 'pleave') {
                $l_type = 'Paternity Leave';
            }
            if($l_type == 'sleave') {
                $l_type = 'Sick Leave';
            }

            $output .= "<tr><td>" . $l_ename . "</td><td>" . $l_type . "</td><td>" . $l_file . "</td>
    <td>" . $l_sdate . "</td><td>" . $l_duration . "</td><td>" . $status . "</td>
    <td><button type='button' class='view-btn   col-3' data-bs-toggle='modal'data-bs-target='#viewModal' title='View' data-sid=" . $l_id . ">
    <i class='fa fa-eye'></i></button>
    <button type='button' class='accept-btn  col-3' data-bs-toggle='modal' data-bs-target='#acceptModal' title='Accept' data-sid=" . $l_id . " $disableAccept>
    <i class='bx bxs-like' ></i>
    </button>
    <button type='button' class='reject-btn col-3' data-bs-toggle='modal' data-bs-target='#rejectModalDashboard' title='Reject' data-sid=" . $l_id . " $disableReject>
    <i class='fa fa-ban'></i>
    </button></td>
    
    </tr>";
        }
    }
    else{
        $output = "<tr class='.text-uppercase'><td colspan='12' class='p-5'><h4>No data found</h4></td></tr>";
    }
}
#endregion
#region mini dashboard
if($process=="right"){
    $leaves=0;
    // $statement=" AND l_status NOT LIKE '%0_446%'";
    // $p4Q="SELECT * FROM formspic WHERE fldRole=4";
    // $p4Stmt=$connkdt->query($p4Q);
    // $arrP4=$p4Stmt->fetchAll();
    // foreach($arrP4 AS $mgaP4){
    //     $st="0_".$mgaP4['fldEmployeeNum'];
    //     $statement.=" AND l_status NOT LIKE '%$st%'";
    // }

    

    $lQ="SELECT * FROM leave_info WHERE l_sdate >='$today' AND l_eid<>'$eNum' AND l_eid IN $dbList";
    $leaveStmt=$conn->query($lQ);
    $arrLeave=$leaveStmt->fetchAll();
    if(count($arrLeave)>0){
        foreach($arrLeave as $leav){
            $l_eid=$leav['l_eid'];
            $lstat=$leav['l_status'];
            $reason = $leav['l_reason'];
            $groupNiyaQ="SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum='$l_eid'";
            $groupNiyaStmt=$connkdt->query($groupNiyaQ);
            $groupNiya=$groupNiyaStmt->fetchColumn();
            //CHECK PAG OKAY NA
            // if(!checkApprove()){
            //     continue;
            // }
            $grpQ = "SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum=$l_eid";
            $grpStmt=$connkdt->query($grpQ);
            $fldGrp=$grpStmt->fetchAll();
            foreach($fldGrp AS $maingrp){
                $groupniya=$maingrp['fldGroup'];
                
            }
            $sdate=strtotime($leav['l_sdate']);
            $edate=strtotime($leav['l_edate']);
            $tDay=date("Y-m-d");
            if($tDay>=$leav['l_sdate'] && $tDay<=$leav['l_edate']){
                $l_ename = $leav['l_ename'];
                $l_type = $leav['l_type'];
                if ($l_type == 'vleave') {
                    $l_type = 'Vacation Leave';
                }
                if($l_type == 'sleave') {
                    $l_type = 'Sick Leave';
                }
                if($l_type == 'eleave') {
                    $l_type = 'Emergency Leave';
                }
                if($l_type == 'mleave') {
                    $l_type = 'Maternity Leave';
                }
                if($l_type == 'pleave') {
                    $l_type = 'Paternity Leave';
                }
                if($l_type == 'sleave') {
                    $l_type = 'Sick Leave';
                }
                
                $output .= "<tr title='Reason: $reason'>
                <td class='col-1'>
                    <div class='imgBx'><img src='images/user.png'></div>
                </td>
                <td class='col-11 text-start info'>
                    <h4>" . $l_ename . "<br><span>" . $groupniya . " - " . $l_type . "</span></h4>
                </td>
                </tr>";
                $leaves++;
                echo "tanginamo";
            }
        }
    }
    if($leaves==0){
        $output="<tr>
            <td class='justify-content-center text-center'>
            <i class='bx bx-happy' style='font-size:50px;  '></i>
            <p class='fw-700'>No ones on leave today</p>
                                </td>
        </tr>";
    }
}
#endregion
#region function
function checkApprove($grp,$stt){
    GLOBAL $connkdt;
    $vool=FALSE;
    $chkRoleQ="SELECT * FROM formspic WHERE fldRole>2 AND fldGroups LIKE '%$grp%'";
    $chkRoleStmt=$connkdt->query($chkRoleQ);
    $chkRoleArr=$chkRoleStmt->fetchAll();
    foreach($chkRoleArr AS $chks){
        $chkr=$chks['fldEmployeeNum'];
        if(substr_count($stt,"1_$chkr")>0){
            $vool=TRUE;
            break;
        }
    }
    return $vool;

}
#endregion

echo $output;
?>