<?php
    require_once '../Includes/formsdb.php';
    
    $datasid = $_REQUEST['sid'];
    $vlcount = $_REQUEST['vlcount'];
    $slcount = $_REQUEST['slcount'];
    $elcount = $_REQUEST['elcount'];
    $mplcount = $_REQUEST['mplcount'];
    $ptblcount = $_REQUEST['ptblcount'];


   
    
    
$insertQuery="UPDATE leave_confirmation SET lc_vl =:vlcount, lc_sl =:slcount,
    lc_el =:elcount, lc_pml =:mplcount, lc_ptbl = :ptblcount WHERE lc_id =:datasid";

$insertStmt=$conn->prepare($insertQuery);
$insertStmt->execute([':vlcount'=>$vlcount, ':slcount'=>$slcount, ':elcount'=>$elcount,
     ':mplcount'=>$mplcount,':ptblcount'=>$ptblcount, ':datasid'=>$datasid ]);


?>