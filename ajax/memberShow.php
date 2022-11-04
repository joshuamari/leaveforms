
<?php

require_once '../Includes/dbconnectkdtph.php';

$adGroup = '';
if (isset($_REQUEST['adGroup'])) {
    $adGroup = $_REQUEST['adGroup'];
}
$empId = $_REQUEST['empId'];


$output = '';


    foreach ($adGroup as $groups) {
    $insertQuery = "SELECT fldEmployeeNum, fldGender, CONCAT(fldFirstname,' ', fldSurname) AS memberName FROM emp_prof WHERE fldGroup=:adGroup AND fldEmployeeNum<>:empId ";
    $insertStmt = $connkdt->prepare($insertQuery);
    $insertStmt->execute([':adGroup' => $groups, ':empId' => $empId]);


    if ($insertStmt->rowCount() > 0) {
        $arrPic = $insertStmt->fetchAll();
        foreach ($arrPic as $rowShow) {
            $member = $rowShow['memberName'];
            $memberid = $rowShow['fldEmployeeNum'];
            $gender = $rowShow['fldGender'];
            

            $output .= "<option class='member' dataid='$memberid' gender='$gender'> $member </option>";
        }
    }
}




echo $output;
