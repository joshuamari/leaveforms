<?php
require_once '../Includes/dbconnectkdtph.php';
date_default_timezone_set("Asia/Manila");

$employeeNameQ="SELECT SELECT * FROM emp_prof WHERE fldEmployeeNum='$eid'";
$empStmt=$connkdt->query($employeeNameQ);
$empArr=$empStmt->fetchAll();
foreach($memArr AS $mem){
    $member=$mem['fldFirstname']." ".$mem['fldSurname'];
}

$roleQ="SELECT * FROM formspic WHERE fldEmployeeNum='$eid'";
$roleStmt=$connkdt->query($roleQ);
$arrRole=$roleStmt->fetchAll();
if(count($arrRole)>0){
    foreach($arrRole as $roles){
        $role=$roles['fldRole'];
    }
    $statement=" AND fldRole>$role";
}
$approversQ="SELECT * FROM `formspic` WHERE fldGroups LIKE '%$empGroup%' $statement";
$approversStmt=$connkdt->query($approversQ);
$arrApprover=$approversStmt->fetchAll();
if(count($arrApprover)>0){
    foreach($arrApprover as $app){
        // array_push($approvers,$app['fldEmployeeNum']);
        if($app['fldRole']==4){
            $approvers=$app['fldEmployeeNum'];
        }
        $employeeNameQ="SELECT SELECT * FROM emp_prof WHERE fldEmployeeNum='$approvers'";
        $empStmt=$connkdt->query($employeeNameQ);
        $empArr=$empStmt->fetchAll();
        foreach($memArr AS $mem){
            $useFN=$mem['fldFirstname'];
}

    }
}
else{
    $approvers='446';
}

$deetsQ="SELECT ep.fldFirstName,kl.fldOutlook FROM emp_prof AS ep JOIN kdtlogin AS kl ON ep.fldEmployeeNum=kl.fldEmployeeNum WHERE ep.fldEmployeeNum=$approvers";
$deetsStmt=$connkdt->query($deetsQ);
$deetsArr=$deetsStmt->fetchAll();
foreach($deetsArr AS $deets){
    $userFN=$deets['fldFirstName'];
    $userOL=$deets['fldOutlook'];
}
$to=$userOL;

//email code start

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: kdtdev01-kdt@corp.khi.co.jp";
$subject='NEW PENDING: Leave Application';
$msg=`
<html>
<head>
<title>Leave Application</title>
</head>
<body>
Dear $userFN-san,<br><br>Good day!<br><br>Your member $member filed a leave $todate starting on $sDate due to $reason.<br><br>
Please access < href='http://kdt-ph/forms_test/index.html'>KDT FORMS</a> to take action.<br><br>Thank you and have a good day!<br><br>Best Regards,<br>Systems Group
</body>
</html>
`;
// ini_set('SMTP','mail01.khi.co.jp');
// ini_set('smtp_port',25);
if(mail($to,$subject,$msg,$headers)){
    echo "Success";
}
else{
    echo "Failed";
}
