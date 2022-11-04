<?php
    require_once '../../Includes/formsdb.php';

    $form = $_REQUEST['form'];
    $ename =  $_REQUEST['ename'];
    $eid =  $_REQUEST['eid'];
    $reason =  $_REQUEST['reason'];
    $change =  $_REQUEST['change'];
    $targetDate = $_REQUEST['targetDate'];

    $datefiled =  date('Y-m-d');
    

    $insertQuery="INSERT INTO id_replacement (req_ename, req_eid, req_filed, req_reason, req_tdate, req_form, req_option)
    VALUES (:ename, :eid, :datefiled, :reason, :targetDate, :form, :change)";
    $insertStmt=$conn->prepare($insertQuery);
    $insertStmt->execute([':ename'=>$ename,':eid'=>$eid, ':datefiled'=>$datefiled,
     ':reason'=>$reason, ':targetDate'=>$targetDate, ':form'=>$form, ':change'=>$change ]);

     echo 'application successful';
?>