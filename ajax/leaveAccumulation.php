<?php
    require_once '../Includes/formsdb.php';
    require_once '../Includes/dbconnectkdtph.php';
    
    // $datasid = $_REQUEST['sid'];
    // $vlcount = $_REQUEST['vlcount'];
    // $slcount = $_REQUEST['slcount'];
    $currentDate = Date("Y-m-d");
    $output = '';

$hiredQuery = "SELECT fldEmployeeNum FROM emp_prof WHERE DATEDIFF(CURDATE(),fldDateHired)=273.75 AND fldActive=1 AND flcNick<>''";
$hiredStmt=$connkdt->query($hiredQuery);
if ($hiredStmt->rowCount() > 0) {

    while ($rowShow = $hiredStmt->fetch()) {
        
        $eNum = $rowShow['fldEmployeeNum'];

        $getQuery="SELECT lc_vl,lc_sl FROM leave_confirmation WHERE lc_eid = $eNum";
        $getStmt=$conn->query($getQuery);
        if ($getStmt->rowCount() > 0) {
            while ($rowShow = $getStmt->fetch()) {
                $vlcount = $rowShow['lc_vl'];
                $slcount = $rowShow['lc_sl'];

                $vlcount+=3.75;
                $slcount+=3.75;
                $insertQuery="UPDATE leave_confirmation SET lc_vl =$vlcount, lc_sl=$slcount WHERE lc_eid = $eNum";
                $insertStmt=$conn->query($insertQuery);
            }
        } 
    }
}  
// $hiredQuery = "SELECT fldEmployeeNum FROM emp_prof WHERE DATEDIFF(CURDATE(),fldDateHired)=365";
// $hiredStmt=$connkdt->query($hiredQuery);
// if ($hiredStmt->rowCount() > 0) {

//     while ($rowShow = $hiredStmt->fetch()) {
        
//         $eNum = $rowShow['fldEmployeeNum'];

//         $getQuery="SELECT lc_vl,lc_sl FROM leave_confirmation WHERE lc_eid = $eNum";
//         $getStmt=$conn->query($getQuery);
//         if ($getStmt->rowCount() > 0) {
//             while ($rowShow = $getStmt->fetch()) {
//                 $vlcount = $rowShow['lc_vl'];
//                 $slcount = $rowShow['lc_sl'];

//                 $vlcount+=3.75;
//                 $slcount+=3.75;
//                 $insertQuery="UPDATE leave_confirmation SET lc_vl =$vlcount, lc_sl=$slcount WHERE lc_eid = $eNum";
//                 $insertStmt=$conn->query($insertQuery);
//             }
//         } 
//     }
// }
$hiredQuery = "SELECT fldEmployeeNum FROM emp_prof WHERE DATEDIFF(CURDATE(),fldDateHired)>273.75 AND DATEDIFF(CURDATE(),fldDateHired)<=1095";
$hiredStmt=$connkdt->query($hiredQuery);
if ($hiredStmt->rowCount() > 0) {

    while ($rowShow = $hiredStmt->fetch()) {
        
        $eNum = $rowShow['fldEmployeeNum'];

        $getQuery="SELECT lc_vl,lc_sl FROM leave_confirmation WHERE lc_eid = $eNum";
        $getStmt=$conn->query($getQuery);
        if ($getStmt->rowCount() > 0) {
            while ($rowShow = $getStmt->fetch()) {
                $vlcount = $rowShow['lc_vl'];
                $slcount = $rowShow['lc_sl'];

                $vlcount+=1.25;
                $slcount+=1.25;
                $insertQuery="UPDATE leave_confirmation SET lc_vl =$vlcount, lc_sl=$slcount WHERE lc_eid = $eNum";
                $insertStmt=$conn->query($insertQuery);
            }
        } 
    }
}

$hiredQuery = "SELECT fldEmployeeNum FROM emp_prof WHERE DATEDIFF(CURDATE(),fldDateHired)>1095";
$hiredStmt=$connkdt->query($hiredQuery);
if ($hiredStmt->rowCount() > 0) {

    while ($rowShow = $hiredStmt->fetch()) {
        
        $eNum = $rowShow['fldEmployeeNum'];

        $getQuery="SELECT lc_vl,lc_sl FROM leave_confirmation WHERE lc_eid = $eNum";
        $getStmt=$conn->query($getQuery);
        if ($getStmt->rowCount() > 0) {
            while ($rowShow = $getStmt->fetch()) {
                $vlcount = $rowShow['lc_vl'];
                $slcount = $rowShow['lc_sl'];

                $vlcount+=1.25;
                $slcount+=1.5;
                $insertQuery="UPDATE leave_confirmation SET lc_vl =$vlcount, lc_sl=$slcount WHERE lc_eid = $eNum";
                $insertStmt=$conn->query($insertQuery);
            }
        } 
    }
}
        
        $tryQuery="SELECT * FROM leave_confirmation WHERE lc_eid=487";
        $tryStmt=$conn->query($tryQuery);
        if ($tryStmt->rowCount() > 0) {
            while ($rowShow = $tryStmt->fetch()) {
                $vlcount = $rowShow['lc_vl'];
                $slcount = $rowShow['lc_sl'];

                $output .= "<div>".$vlcount." ".$slcount."</div>";
            }
        }
    

echo $output;

?>