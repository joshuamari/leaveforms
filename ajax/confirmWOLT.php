<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion
#region initialize variables
$proc = 'left';
if (isset($_REQUEST['proc'])) {
    $proc = $_REQUEST['proc'];
}
$card = 'all';
if (isset($_REQUEST['card'])) {
    $card = $_REQUEST['card'];
}
$statusStatement='';
switch ($card){
    case "pending":
        $statusStatement=" AND l_remarks IS NULL"; 
        break;
    case "accepted":
        $statusStatement=" AND l_remarks=1"; 
        break;
    case "rejected":
        $statusStatement=" AND l_remarks<>1"; 
        break;
}
$eNum= '';
if (isset($_REQUEST['eNum'])) {
    $eNum = $_REQUEST['eNum'];
}
$sort= '';
if (isset($_REQUEST['sort'])) {
    $sort = $_REQUEST['sort'];
}
$sortdate = 'DESC';
if($sort == 1){
    $sortdate = 'ASC';
}
$leave = '';
$leaveStmt='';
if (isset($_REQUEST['leave'])) {
    $leave = $_REQUEST['leave'];
    if ($leave != 'all'){
        $leaveStmt = "AND l_type='$leave'";
    }
}
$search = '';
if (isset($_REQUEST['search'])) {
    $search = $_REQUEST['search'];
}
$today = date('Y-m-d');
$output = '';
#endregion

#region main
    $leaves=0;
    $lQ="SELECT * FROM leave_info WHERE l_sdate >='$today' AND l_eid<>'$eNum' GROUP BY l_eid ";
    $leaveStmt=$conn->query($lQ);
    $arrLeave=$leaveStmt->fetchAll();
    if(count($arrLeave)>0){
        foreach($arrLeave as $leav){
            $l_eid=$leav['l_eid'];
            $lstat=$leav['l_status'];
            $reason = $leav['l_reason'];
            // if(substr_count($lstat,"1_")<1){
            //     continue;
            // }
            $groupNiyaQ="SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum='$l_eid'";
            $groupNiyaStmt=$connkdt->query($groupNiyaQ);
            $groupNiya=$groupNiyaStmt->fetchColumn();
            if(!checkApprove($groupNiya,$lstat)){
                continue;
            }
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
                if($l_type == 'ptbleave') {
                    $l_type = 'PTB Leave';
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


echo $output;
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
?>