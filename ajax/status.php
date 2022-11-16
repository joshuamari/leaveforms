<?php
    require_once '../Includes/formsdb.php';
    $empId = $_REQUEST['empId'];
    $stat = $_REQUEST['stat'];
    $sid = $_REQUEST['sid'];
   
    $array = array();
    
$insertQuery="SELECT l_status FROM leave_info WHERE l_id='$sid'";
$insertStmt=$conn->query($insertQuery);
$lstatus=$insertStmt->fetchColumn();

if(empty($lstatus)){
    
    array_push($array,$stat."_".$empId);
    $arr = serialize($array);


    $insertQuery="UPDATE leave_info SET l_status =:val WHERE l_id='$sid'";
    $insertStmt=$conn->prepare($insertQuery);
    $insertStmt->execute([':val'=>$arr ]);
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

    $insertQuery="UPDATE leave_info SET l_status =:val WHERE l_id='$sid'";
    $insertStmt=$conn->prepare($insertQuery);
    $insertStmt->execute([':val'=>$arr ]);
}

echo "Success";
?>