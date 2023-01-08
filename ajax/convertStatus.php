<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables
$insertQ="INSERT INTO leave_accept(fldLeaveID,fldEmployeeNum,fldAccept) VALUES(:l_id,:l_empNum,:l_accept)";
$insertStmt=$conn->prepare($insertQ);
#endregion

#region main
//LOOP ALL SA leave_info
$loopQ="SELECT * FROM leave_info WHERE l_status<>'' ";
$loopStmt=$conn->query($loopQ);
$loopArr=$loopStmt->fetchAll();
    //foreach leave, get status array
    foreach($loopArr AS $lvs){
        $l_id=$lvs['l_id'];
        $stats=unserialize($lvs['l_status']);
        //foreach array item, ipasok sa leave_accept leaveID,leaveAccept,empNum
        foreach($stats AS $stat){
            $l_accept=explode("_",$stat)[0];
            $l_empNum=explode("_",$stat)[1];
            $insertStmt->execute([":l_id"=>$l_id,":l_empNum"=>$l_empNum,":l_accept"=>$l_accept]);
            var_dump($stat);
            echo "<br>";
        }
    }
#endregion

#region function

#endregion
?>