<?php
    require_once '../Includes/formsdb.php';
    $val = $_REQUEST['val'];
    $sid = $_REQUEST['sid'];
   
    $array = array();
    
$insertQuery="SELECT l_status FROM leave_info WHERE l_id='$sid'";
$insertStmt=$conn->query($insertQuery);
$lstatus=$insertStmt->fetchColumn();

if(empty($lstatus)){
    
    array_push($array,$val);
    $arr = serialize($array);


    $insertQuery="UPDATE leave_info SET l_status =:val WHERE l_id='$sid'";
    $insertStmt=$conn->prepare($insertQuery);
    $insertStmt->execute([':val'=>$arr ]);
}
else {
    var_dump($lstatus);
    $array = unserialize($lstatus);
    
    array_push($array, $val);
    $arr = serialize($array); 

    $insertQuery="UPDATE leave_info SET l_status =:val WHERE l_id='$sid'";
    $insertStmt=$conn->prepare($insertQuery);
    $insertStmt->execute([':val'=>$arr ]);
}
// var_dump($arr) ;

?>