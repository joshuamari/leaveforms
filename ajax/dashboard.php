<?php

require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
date_default_timezone_set('Asia/Manila');

$card = 'all';
if (isset($_REQUEST['card'])) {
    $card = $_REQUEST['card'];
}
$sort= '';
if (isset($_REQUEST['sort'])) {
    $sort = $_REQUEST['sort'];
}
$process= 'left';
if (isset($_REQUEST['process'])) {
    $process = $_REQUEST['process'];
}
$process= 'left';
if (isset($_REQUEST['process'])) {
    $process = $_REQUEST['process'];
}
$eNum= '';
if (isset($_REQUEST['eNum'])) {
    $eNum = $_REQUEST['eNum'];
}
$empRole= '';
if (isset($_REQUEST['empRole'])) {
    $eNum = $_REQUEST['empRole'];
}
$approvers = '';
if (isset($_REQUEST['approvers'])) {
    $approvers = $_REQUEST['approvers'];
}
$search = '';
if (isset($_REQUEST['search'])) {
    $search = $_REQUEST['search'];
}
$leave = '';
$leaveStmt='';
if (isset($_REQUEST['leave'])) {
    $leave = $_REQUEST['leave'];
    if ($leave != 'all'){
        $leaveStmt = 'AND l_type=:leave';
    }
}
$output = "";
$today = date('Y-m-d');

$sortdate = 'DESC';
if($sort == 1){
    $sortdate = 'ASC';
}


if ($process == 'left') {
    if ($card == 'pending') {
        $insertQuery = "SELECT * FROM leave_info WHERE l_eid<>:eid AND l_ename LIKE :search $leaveStmt AND l_status NOT LIKE '%$eNum%' ORDER BY l_file $sortdate ";
    }
    elseif ($card == 'accepted'){
        $insertQuery = "SELECT * FROM leave_info WHERE l_eid<>:eid AND l_ename LIKE :search $leaveStmt AND l_status LIKE '%1_$eNum%' ORDER BY l_file $sortdate ";
    }
    elseif ($card == 'rejected') {
        $insertQuery = "SELECT * FROM leave_info WHERE l_eid<>:eid AND l_ename LIKE :search $leaveStmt AND l_status LIKE '%0_$eNum%' ORDER BY l_file $sortdate ";
    }
    elseif ($card == 'all')  {
        $insertQuery = "SELECT * FROM leave_info  WHERE l_eid<>:eid AND l_ename LIKE :search $leaveStmt ORDER BY l_file $sortdate";
    }

        $insertStmt = $conn->prepare($insertQuery);
        if($leave=='all'){
            $insertStmt->execute([':eid'=>$eNum,':search'=>'%'.$search.'%']);
        }
        else{
            $insertStmt->execute([':eid'=>$eNum,':search'=>'%'.$search.'%', ':leave'=>$leave]);
        }
        
        $arr = $insertStmt->fetchAll();
        if ($insertStmt->rowCount() > 0) {

            foreach($arr as $entries) {
                $l_id = $entries['l_id'];
                $l_ename = $entries['l_ename'];
                $l_type =$entries['l_type'];
                $l_file = $entries['l_file'];
                $l_sdate = $entries['l_sdate'];
                $l_status = $entries['l_status'];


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

                

                if ($l_type == 'vleave') {
                    $l_type = 'Vacation Leave';
                } elseif ($l_type == 'sleave') {
                    $l_type = 'Sick Leave';
                } elseif ($l_type == 'eleave') {
                    $l_type = 'Emergency Leave';
                } elseif ($l_type == 'mleave') {
                    $l_type = 'Maternity Leave';
                } elseif ($l_type == 'pleave') {
                    $l_type = 'Paternity Leave';
                } elseif ($l_type == 'sleave') {
                    $l_type = 'Sick Leave';
                }

                $output .= "<tr><td>" . $l_ename . "</td><td>" . $l_type . "</td><td>" . $l_file . "</td>
        <td>" . $l_sdate . "</td><td>" . $status . "</td>
        <td><button type='button' class='view-btn   col-3' data-bs-toggle='modal'data-bs-target='#viewModal' data-sid=" . $l_id . ">
        <i class='fa fa-eye' data-toggle='tooltip' title='view'></i></button>
        <button type='button' class='accept-btn  col-3' data-bs-toggle='modal' data-bs-target='#acceptModal' data-sid=" . $l_id . " $disableAccept>
        <i class='bx bxs-like' data-toggle='tooltip' title='accept'></i>
        </button>
        <button type='button' class='reject-btn col-3' data-bs-toggle='modal' data-bs-target='#rejectModal' data-sid=" . $l_id . " $disableReject>
        <i class='fa fa-ban' data-toggle='tooltip' title='reject'></i>
        </button></td>
        
        </tr>";
            }
        }
        else{
            $output = "<tr class='.text-uppercase'><td colspan='12' class='p-5'><h4>No data found</h4></td></tr>";
        }
    
    
};


if ($process == 'right') {
    $statement=" AND l_status NOT LIKE '%0_446%'";
    $p4Q="SELECT * FROM formspic WHERE fldRole=4";
    $p4Stmt=$connkdt->query($p4Q);
    $arrP4=$p4Stmt->fetchAll();
    foreach($arrP4 AS $mgaP4){
        $st="0_".$mgaP4['fldEmployeeNum'];
        $statement.=" AND l_status NOT LIKE '%$st%'";
    }
    $leaveids=array();
    $leaveQ="SELECT * FROM leave_info WHERE l_sdate >='$today' AND l_eid<>'$eNum' $statement";
    $leaveStmt=$conn->query($leaveQ);
    $arrLeave=$leaveStmt->fetchAll();
    $output="<tr>
         <td class='justify-content-center text-center'>
         <i class='bx bx-happy' style='font-size:50px;  '></i>
          <p class='fw-700'>No ones on leave today</p>
                             </td>
     </tr>";
    if(count($arrLeave)>0){
        $output='';
        foreach($arrLeave as $leav){
            $sdate=strtotime($leav['l_sdate']);
            $edate=strtotime($leav['l_edate']);
            $tDay=strtotime($today);
            if($tDay>=$sdate && $tDay<=$edate){
                $l_ename = $leav['l_ename'];
            $l_type = $leav['l_type'];
                if ($l_type == 'vleave') {
                    $l_type = 'Vacation Leave';
                } elseif ($l_type == 'sleave') {
                    $l_type = 'Sick Leave';
                } elseif ($l_type == 'eleave') {
                    $l_type = 'Emergency Leave';
                } elseif ($l_type == 'mleave') {
                    $l_type = 'Maternity Leave';
                } elseif ($l_type == 'pleave') {
                    $l_type = 'Paternity Leave';
                } elseif ($l_type == 'sleave') {
                    $l_type = 'Sick Leave';
                }
    
                    $output .= "<tr>
                    <td class='col-1'>
                        <div class='imgBx'><img src='images/image1.jpg'></div>
                    </td>
                    <td class='col-11 text-start info'>
                        <h4>" . $l_ename . "<br><span>" . $l_type . "</span></h4>
                    </td>
                </tr>";
            }
        }
    }
}
echo $output;