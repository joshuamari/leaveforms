<?php
require_once '../Includes/dbconnectkdtph.php';
date_default_timezone_set("Asia/Manila");

$employeeNameQ = "SELECT * FROM emp_prof WHERE fldEmployeeNum='$eid'";
$empStmt = $connkdt->query($employeeNameQ);
$empArr = $empStmt->fetchAll();
foreach ($empArr as $mem) {
    $member = $mem['fldFirstname'] . " " . $mem['fldSurname'];
    $empGroup = $mem['fldGroup'];
}
$statement = "";
$roleQ = "SELECT * FROM formspic WHERE fldEmployeeNum='$eid'";
$roleStmt = $connkdt->query($roleQ);
$arrRole = $roleStmt->fetchAll();
if (count($arrRole) > 0) {
    foreach ($arrRole as $roles) {
        $role = $roles['fldRole'];
    }
    $statement = " AND fldRole>$role";
}
$approversQ = "SELECT * FROM `formspic` WHERE fldGroups LIKE '%$empGroup%' $statement";
$approversStmt = $connkdt->query($approversQ);
$arrApprover = $approversStmt->fetchAll();
if (count($arrApprover) > 0) {
    foreach ($arrApprover as $app) {
        // array_push($approvers,$app['fldEmployeeNum']);
        // if($app['fldRole']==4){
        //     $approvers=$app['fldEmployeeNum'];
        // }
        // $employeeNameQ="SELECT * FROM emp_prof WHERE fldEmployeeNum='$approvers'";
        // $empStmt=$connkdt->query($employeeNameQ);
        // $empArr=$empStmt->fetchAll();
        $appNum = $app['fldEmployeeNum'];
        $deetsQ = "SELECT ep.fldSurname,kl.fldOutlook FROM emp_prof AS ep JOIN kdtlogin AS kl ON ep.fldEmployeeNum=kl.fldEmployeeNum WHERE ep.fldEmployeeNum='$appNum'";
        $deetsStmt = $connkdt->query($deetsQ);
        $deetsArr = $deetsStmt->fetchAll();
        foreach ($deetsArr as $deets) {
            $userSN = $deets['fldSurname'];
            $userOL = $deets['fldOutlook']; //pag prod
            // $userFN="Collene Keith";
            // $userOL="medrano_c-kdt@corp.khi.co.jp";
            // $userSN="Joshua Mari";
            // $userOL = "coquia-kdt@corp.khi.co.jp"; //pag testing
        }
        sendPending($userOL, $userSN, $member, $todate, $sDate, $reason);
        // foreach($memArr AS $mem){
        //     $useFN=$mem['fldFirstname'];
        //     $deetsQ="SELECT ep.fldFirstName,kl.fldOutlook FROM emp_prof AS ep JOIN kdtlogin AS kl ON ep.fldEmployeeNum=kl.fldEmployeeNum WHERE ep.fldEmployeeNum=$approvers";
        //     $deetsStmt=$connkdt->query($deetsQ);
        //     $deetsArr=$deetsStmt->fetchAll();
        //     foreach($deetsArr AS $deets){
        //         $userFN=$deets['fldFirstName'];
        //         $userOL=$deets['fldOutlook'];
        //     }
        //     $to=$userOL;
        // }
        // break; //comment pag prod
    }
} else {
    $deetsQ = "SELECT ep.fldSurname,kl.fldOutlook FROM emp_prof AS ep JOIN kdtlogin AS kl ON ep.fldEmployeeNum=kl.fldEmployeeNum WHERE ep.fldEmployeeNum='$kdtPresident' ORDER BY ep.fldID DESC";
    $deetsStmt = $connkdt->query($deetsQ);
    $deetsArr = $deetsStmt->fetchAll();
    foreach ($deetsArr as $deets) {
        $userSN = $deets['fldSurname'];
        $userOL = $deets['fldOutlook'];
    }
    sendPending($userOL, $userSN, $member, $todate, $sDate, $reason);
}



//email code start
function sendPending($toEmail, $toName, $fromName, $fileDate, $startDate, $reasonLeave)
{
    $protocol = (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on') ? "https" : "http";
    $host = $_SERVER['HTTP_HOST'];
    $link = $protocol . "://" . $host;
    $headers = "MIME-Version: 1.0" . "\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
    $headers .= "From: KDT Dev<sh.kdt_sys_helpdesk@global.kawasaki.com>";
    $subject = 'NEW PENDING: Leave Application';
    $msg = "
    <html>
    <head>
    <title>Leave Application</title>
    </head>
    <body>
    Dear $toName-san,<br><br>Good day!<br><br>Your member $fromName filed a leave on $fileDate starting from $startDate due to:<br><br><b>$reasonLeave</b><br><br>
    <p style='color: red; font-weight: bold;'>Note: Please check your members' schedule in the OnTime Calendar before approving.</p><br>
    Please access $link/forms to take action.<br><br>Thank you and have a good day!<br><br>Best Regards,<br>Systems Group
    </body>
    </html>
    ";
    // ini_set('SMTP','mail01.khi.co.jp');
    // ini_set('smtp_port',25);
    if (mail($toEmail, $subject, $msg, $headers)) {
        echo "Email Sent";
    } else {
        echo "Email Failed";
    }
}
