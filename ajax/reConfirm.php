<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables

#endregion

#region main
$insertQuery = "SELECT * FROM leave_info WHERE l_remarks=1 AND l_sdate LIKE '%2023%'";
    $insertStmt=$conn->query($insertQuery);
    $arr = $insertStmt->fetchAll();
    if ($insertStmt->rowCount() > 0) {
            foreach($arr as $entries) {
                $l_id = $entries['l_id'];
                $leid = $entries['l_eid'];
                $l_type = $entries['l_type'];
                $l_duration = $entries['l_duration'];
                // if(!checkApprove($l_id,$leid)){
                //     continue;
                // }
                $clmn="";
                switch($l_type){
                    case "vleave":
                        $clmn="lc_vl";
                        break;
                    case "sleave":
                        $clmn="lc_sl";
                        break;
                    }
                $vl=getLeave($clmn,$leid);
                $sl=getLeave($clmn,$leid);
                switch($clmn){
                    case "lc_vl":
                        $leave_remain=$vl;
                        break;
                    case "lc_sl":
                        $leave_remain=$sl;
                        break;
                    }
                $leaveCount=$leave_remain-$l_duration;
                $x=0;
                if($leaveCount<0){
                    $x=abs($leaveCount);
                    $updatelcQ="UPDATE leave_confirmation SET $clmn=0 WHERE lc_eid=:l_eid";
                    
                    $updatelcStmt=$conn->prepare($updatelcQ);
                    $updatelcStmt->execute([":l_eid"=>$leid]);
                    $updateliQ="UPDATE leave_info SET l_lwop=:x WHERE l_id=:leaveID";
                    $updateliStmt=$conn->prepare($updateliQ);
                    $updateliStmt->execute([":x"=>$x,":leaveID"=>$leid]);
                }
                else{
                    $updatelcQ="UPDATE leave_confirmation SET $clmn=:leaveCount WHERE lc_eid=:l_eid";
                    $updatelcStmt=$conn->prepare($updatelcQ);
                    $updatelcStmt->execute([":leaveCount"=>$leaveCount,":l_eid"=>$leid]);
                }
                echo "$l_id,$leid,$vl,$sl,$leaveCount<br>";
            }
    }
#endregion

#region function
// function checkApprove($lid,$eid){
//     GLOBAL $conn;
//     $req=getRequired($eid);
//     $vool=TRUE;
//     $checkQ="SELECT COUNT(*) FROM leave_accept WHERE fldLeaveID='$lid' AND fldAccept=1";
//     $checkStmt=$conn->query($checkQ);
//     $checkCount=$checkStmt->fetchColumn();
//     if($checkCount<$req){
//         $vool=FALSE;
//     }
//     return $vool;

// }
// function getRequired($empid){
//     GLOBAL $connkdt;
//     $role="0";
//     $roleQ="SELECT fldRole FROM formspic WHERE fldEmployeeNum='$empid'";
//     $roleStmt=$connkdt->query($roleQ);
//     if($roleStmt->rowCount()>0){
//         $role=$roleStmt->fetchColumn();
//     }
//     $mgaOne=["2","3","4"];
//     $required=2;
//     if(in_array($role,$mgaOne)){
//         $required=1;
//     }
//     return $required;
// }
function getLeave($typ,$eid){
    GLOBAL $conn;
    $leave_remain=0;
    
    $leave_remainQ="SELECT $typ FROM leave_confirmation WHERE lc_eid=:l_eid";
    $leave_remainStmt=$conn->prepare($leave_remainQ);
    $leave_remainStmt->execute([":l_eid"=>$eid]);
    $leave_remain=$leave_remainStmt->fetchColumn();
    return $leave_remain;
}
#endregion
?>