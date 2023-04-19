<?php
    require_once '../Includes/formsdb.php';
    require_once '../Includes/dbconnectkdtph.php';
    

    $currentDate = strtotime(date("$yr-01")."+1 month");
    $rehire=array();
    $ctrlList="AND fldEmployeeNum NOT IN (";
    $ctrlQuery="SELECT ep.fldEmployeeNum FROM emp_prof AS ep JOIN kdtpositions AS kp ON ep.fldDesig=kp.fldAcro WHERE kp.fldFull LIKE '%Contractual%'";
    $ctrlStmt=$connkdt->query($ctrlQuery);
    if($ctrlStmt->rowCount()>0){
        $ctrlArr=$ctrlStmt->fetchAll();
        foreach($ctrlArr AS $ctrls){
            $empNum = $ctrls['fldEmployeeNum'];
            $ctrlList .= "'$empNum',";
        }
    }
        // $ctrlList=rtrim($empList,",");
        $ctrlList.="'$kdtPresident')";
    $rehireQ="SELECT * FROM `emp_prof` WHERE fldActive=1 $ctrlList GROUP BY fldName HAVING COUNT(fldName)>1";
    $rehireStmt=$connkdt->query($rehireQ);
    if($rehireStmt->rowCount()>0){
        $rehireArr=$rehireStmt->fetchAll();
        foreach($rehireArr AS $rh){
            array_push($rehire,$rh['fldName']);
        }
    }
    //#region renew contract
    if(date("Y-m-d",$currentDate)=="2023-04-01"){
        $newBalQ="UPDATE leave_confirmation SET lc_vl=15 WHERE lc_eid=20002";
        $newBalStmt=$conn->query($newBalQ);
    }
    //#endregion

$hiredQuery = "SELECT fldEmployeeNum,fldDateHired,fldName FROM emp_prof WHERE fldActive=1 AND fldNick<>'' $ctrlList";
$hiredStmt=$connkdt->query($hiredQuery);
if ($hiredStmt->rowCount() > 0) {
    while ($rowShow = $hiredStmt->fetch()) {
        $sladd=0;
        $vladd=0;
        $eNum = $rowShow['fldEmployeeNum'];
        $dateHired = $rowShow['fldDateHired'];
        $ename=$rowShow['fldName'];
        $ninemonthsDate=strtotime(date("Y-m-01",strtotime($dateHired."+ 9 months")));
        $threeyearsDate=strtotime(date("Y-m-01",strtotime($dateHired."+ 3 years")));
        $startmonthDate=strtotime(date("Y-m-01",strtotime($dateHired."+ 1 month")));
        $startEarnDate=$ninemonthsDate;
        if(in_array($ename,$rehire)){
            $startEarnDate=$startmonthDate;
        }
        if($currentDate>=$startEarnDate && $currentDate<=$threeyearsDate){
            $sladd=1.25; //PAPALITAN TO GALING DB SOON TINATAMAD LANG AKO NGAYON
            $vladd=1.25; //PAPALITAN TO GALING DB SOON TINATAMAD LANG AKO NGAYON
        }
        if($currentDate>$threeyearsDate){
            $sladd=1.5; //PAPALITAN TO GALING DB SOON TINATAMAD LANG AKO NGAYON
            $vladd=1.25; //PAPALITAN TO GALING DB SOON TINATAMAD LANG AKO NGAYON
        }
        if($currentDate==$ninemonthsDate){
            $sladd=3.75;
            $vladd=3.75;
        }
        $getQuery="SELECT lc_vl,lc_sl FROM leave_confirmation WHERE lc_eid = $eNum";
        $getStmt=$conn->query($getQuery);
        if ($getStmt->rowCount() > 0) {
            while ($rowShow = $getStmt->fetch()) {
                $vlcount = $rowShow['lc_vl'];
                $slcount = $rowShow['lc_sl'];
                $vlcount+=$vladd;
                $slcount+=$sladd;
                $insertQuery="UPDATE leave_confirmation SET lc_vl =:vlcount, lc_sl=:slcount WHERE lc_eid = :eNum";
                $insertStmt=$conn->prepare($insertQuery);
                $insertStmt->execute([":eNum"=>$eNum,":vlcount"=>$vlcount,":slcount"=>$slcount]);
            }
        } 
    }
}  
require_once "clickAccumulation.php";
?>
<!-- $hiredQuery = "SELECT fldEmployeeNum FROM emp_prof WHERE DATEDIFF(CURDATE(),fldDateHired)=365";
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
    

echo $output; -->