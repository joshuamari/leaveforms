<?php
    require_once '../../Includes/formsdb.php';


    $ename =  $_REQUEST['ename'];
    $eid =  $_REQUEST['eid'];
    $ret =  $_REQUEST['ret'];
    $sDate =  $_REQUEST['sDate'];
    $eDate =  $_REQUEST['eDate'];
    $points =  $_REQUEST['points'];
    $points=serialize($points);
    $reason =  $_REQUEST['reason'];
    $fDate =  $_REQUEST['datefiled'];
    

    $insertQuery="INSERT INTO wfh_request (wfh_empName, wfh_empNum, wfh_filed, wfh_sdate, wfh_edate, wfh_points, wfh_reason, wfh_condition)
    VALUES (:ename, :eid, :fDate, :sDate, :eDate, :points , :reason, :ret)";
    $insertStmt=$conn->prepare($insertQuery);
    $insertStmt->execute([':ename'=>$ename,':eid'=>$eid, ':fDate'=>$fDate, ':sDate'=>$sDate,
     ':eDate'=>$eDate, ':points'=>$points, ':reason'=>$reason, ':ret'=>$ret ]);


?>