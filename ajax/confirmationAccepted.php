<?php
#region require Database Connetions
    require_once '../Includes/formsdb.php';
#endregion
#region initialize variables   
$sid = $_REQUEST['sid'];

$empId= '';
if (isset($_REQUEST['empId'])) {
$empId = $_REQUEST['empId'];
}
$stat= '';
if (isset($_REQUEST['stat'])) {
$stat = $_REQUEST['stat'];
}
$remarks= '';
if (isset($_REQUEST['remarks'])) {
$remarks = $_REQUEST['remarks'];
}
$array = array();


   
#endregion

#region main
    
$insertQuery="SELECT l_duration, l_type,l_eid FROM leave_info WHERE l_id='$sid'";
$insertStmt=$conn->query($insertQuery);
$lcount=$insertStmt->fetchAll();

if ($insertStmt->rowCount() > 0) {

    foreach($lcount as $entry) {
        $l_duration = $entry['l_duration'];
        $l_type = $entry['l_type'];
        $l_eid=$entry['l_eid'];

        $try = '';
        if($l_type == 'vleave'){
            $try = 'lc_vl';
        }
        if($l_type == 'sleave'){
            $try = 'lc_sl';
        }
        if($l_type == 'eleave'){
            $try = 'lc_el';
        }
        if($l_type == 'mleave'){
            $try = 'lc_pml';
        }
        if($l_type == 'vleave'){
            $try = 'lc_pml';
        }
        if($l_type == 'lwop'){
            $try = 'lc_lwop';
        }

        $selectQ="SELECT `$try` FROM leave_confirmation WHERE lc_eid='$l_eid'";
        $selectStmt=$conn->query($selectQ);
        $currentCount=$selectStmt->fetchColumn();
        if ($try = 'lc_lwop'){
            $finalCount=$currentCount+$l_duration;  
        }
        else{
           $finalCount=$currentCount-$l_duration; 
        }
        
        // echo $finalCount;

        $updateQ= "UPDATE leave_confirmation SET  `$try` = $finalCount WHERE lc_eid='$l_eid'";
        $updateStmt = $conn->query($updateQ);


        $insertQuery="SELECT l_status FROM leave_info WHERE l_id='$sid'";
        $insertStmt=$conn->query($insertQuery);
        $lstatus=$insertStmt->fetchColumn();

       

        if(empty($lstatus)){

            array_push($array,$stat."_".$empId);
            $arr = serialize($array);
        
        
            $insertQuery="UPDATE leave_info SET l_status =:val, l_remarks=:remarks WHERE l_id='$sid'";
            $insertStmt=$conn->prepare($insertQuery);
            $insertStmt->execute([':val'=>$arr, ':remarks'=>$remarks ]);
        }
        else {
            $array = unserialize($lstatus);
            $keyReject=array_search("0_$empId",$array);
            $keyAccept=array_search("1_$empId",$array);
            var_dump($keyReject);
            echo "<br>";
            var_dump($keyAccept);
            if($keyReject!==false){
                unset($array[$keyReject]);
                $array = array_values($array);
            }
            if($keyAccept!==false){
                unset($array[$keyAccept]);
                $array = array_values($array);
            }
        
            array_push($array,$stat."_".$empId);
            $arr = serialize($array); 
        
            $insertQuery="UPDATE leave_info SET l_status =:val , l_remarks=:remarks WHERE l_id='$sid'";
            $insertStmt=$conn->prepare($insertQuery);
            $insertStmt->execute([':val'=>$arr, ':remarks'=>$remarks ]);
        }
    }

}
#endregion
