<?php
   require_once '../Includes/dbconnectkdtph.php';
   require_once '../Includes/formsdb.php';
$insertQuery = "SELECT fldEmployeeNum FROM emp_prof WHERE fldActive=1 AND fldNick<>'' ORDER BY fldEmployeeNum ";
$insertStmt=$connkdt->query($insertQuery);
$arr = $insertStmt->fetchAll();
if ($insertStmt->rowCount() > 0) {

    foreach($arr as $entries) {

        $eNum = $entries['fldEmployeeNum'];

        $secondQ = "INSERT INTO leave_confirmation (lc_eid) VALUES ($eNum)";
        $secondStmt=$conn->query($secondQ);
    }
}
?>