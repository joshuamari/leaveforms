<?php
require_once '../Includes/dbconnectkdtph.php';
date_default_timezone_set("Asia/Manila");

$deetsQ = "SELECT ep.fldSurname,kl.fldOutlook FROM emp_prof AS ep JOIN kdtlogin AS kl ON ep.fldEmployeeNum=kl.fldEmployeeNum WHERE ep.fldEmployeeNum=$l_eid";
$deetsStmt = $connkdt->query($deetsQ);
$deetsArr = $deetsStmt->fetchAll();
foreach ($deetsArr as $deets) {
    $userSN = $deets['fldSurname'];
    $userOL = $deets['fldOutlook'];
}
$to = $userOL; //pag prod
// $to = "coquia-kdt@corp.khi.co.jp"; //pag testing
//email code start

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: KDT Dev<sh.kdt_sys_helpdesk@global.kawasaki.com>";
$subject = 'Denied: Leave Application';
$msg = "
<html>
<head>
<title>Leave Application</title>
</head>
<body>
Dear $userSN-san,<br><br>Good day!<br><br>Your leave application filed on \"<b>$l_file</b>\" <br><br>has been denied by $picSN-san due to:<br><br><b>$remarks</b><br><br>For further concerns, please contact your leaders.<br><br>Thank you and have a good day!<br><br>Best Regards,<br>Systems Group
</body>
</html>
";
// ini_set('SMTP','mail01.khi.co.jp');
// ini_set('smtp_port',25);
if (mail($to, $subject, $msg, $headers)) {
    echo "Success";
} else {
    echo "Failed";
}
