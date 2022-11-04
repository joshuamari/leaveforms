
<?php 

require_once '../Includes/dbconnectkdtph.php';
$empId = $_REQUEST['empId'];
$process = '';
if (isset($_REQUEST['process'])) {
    $process = $_REQUEST['process'];
}

if ($process == '1'){

    $output='';

    $insertQuery = "SELECT fldRole FROM formspic WHERE fldEmployeeNum=:empId";
$insertStmt = $connkdt->prepare($insertQuery);
$insertStmt->execute([':empId' => $empId]);

while ($rowShow = $insertStmt->fetch()) {
    $role = $rowShow['fldRole'];

    $output .= $role;
}
echo $output;
}
else{
    $grp = array();
$insertQuery = "SELECT * FROM formspic WHERE fldEmployeeNum=:empId";
$insertStmt = $connkdt->prepare($insertQuery);
$insertStmt->execute([':empId' => $empId]);


if ($insertStmt->rowCount() > 0) {
    $arrPic=$insertStmt->fetchAll();
    foreach($arrPic as $rowShow){
        $grp=unserialize($rowShow['fldGroups']);
    }
}echo json_encode($grp);
}






