
<?php 

require_once '../Includes/dbconnectkdtph.php';
$empId = $_REQUEST['empId'];
$process = '';
if (isset($_REQUEST['process'])) {
    $process = $_REQUEST['process'];
}


$grp = array();
$insertQuery = "SELECT * FROM formspic WHERE fldEmployeeNum=:empId";
$insertStmt = $connkdt->prepare($insertQuery);
$insertStmt->execute([':empId' => $empId]);


if ($insertStmt->rowCount() > 0) {
    $arrPic=$insertStmt->fetchAll();
    foreach($arrPic as $rowShow){
        $grp=unserialize($rowShow['fldGroups']);
    }
}
if($empId==$kdtPresident){
$kdtgroupsQ="SELECT * FROM kdtbu WHERE fldDepartment IS NOT NULL";
$kdtgroupStmt=$connkdt->query($kdtgroupsQ);
$grpArr=$kdtgroupStmt->fetchAll();
foreach($grpArr AS $kdtbu){
    array_push($grp,$kdtbu['fldBU']);
}
}
echo json_encode($grp);
?>






