<?php
    require_once '../Includes/formsdb.php';


    $selectedEmp =  $_REQUEST['selectedEmp'];
    $eid =  $_REQUEST['eid'];
    $selLeave =  $_REQUEST['selLeave'];
    $selDay =  $_REQUEST['selDay'];
    $duration =  $_REQUEST['duration'];
    $sDate =  $_REQUEST['sDate'];
    $eDate =  $_REQUEST['eDate'];
    $reason =  $_REQUEST['reason'];
    $selSvId = null;
    $shift =  $_REQUEST['shift'];
    if(isset($_REQUEST['selSvId'])){
         $selSvId =  $_REQUEST['selSvId'];
    }
    $fRawPath='';
    if(isset($_FILES['fPath']['name'])){
        
        $fRawPath = $_FILES['fPath']['name'];
    }
    $upPath="$sDate/$fRawPath";

    $todate =  date('Y-m-d');
    $adGroup = 'null';


    if ($selDay == 'wday'){
        $selDay = 0;
    }
    if ($selDay == 'hday'){
        $selDay = $shift;
    }
    


    $insertQuery="INSERT INTO leave_info (l_ename, l_eid, l_file, l_type,  l_dtype, l_duration, l_sdate, l_edate, l_reason, l_attachment,  l_filedBy)
    VALUES (:ename, :eid, :todate, :selLeave, :selDay, :duration, :sDate, :eDate , :reason, :filepath, :selSvId)";
    $insertStmt=$conn->prepare($insertQuery);

    // if($resultDoc){
    //     echo "Success";
    //     if(isset($_FILES['fPath']['name'])){
    //         require "uploadAttachment.php";
    //         echo "may upload";
    //     }
    //     require "applyEmailNotif.php";
    // }
    // else{
    //     echo "Fail";
    // }

    #region new upload
    $insert=TRUE;
    if(isset($_FILES['fPath']['name'])){
        require "uploadAttachment.php";
    }

    if($insert){
        $resultDoc = $insertStmt->execute([':ename'=>$selectedEmp,':eid'=>$eid, ':todate'=>$todate,
         ':selLeave'=>$selLeave, ':selDay'=>$selDay, ':duration'=>$duration,
         ':sDate'=>$sDate, ':eDate'=>$eDate, ':reason'=>$reason, ':filepath'=>$upPath, ':selSvId'=>$selSvId ]);
         
        // require "applyEmailNotif.php";
    }
    #endregion
?>