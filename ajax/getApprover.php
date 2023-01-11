<?php
require_once "../Includes/dbconnectkdtph.php";

$approvers='';
$empNum='';
if(isset($_REQUEST['empNum'])){
    $empNum=$_REQUEST['empNum'];
}
$empGroup='';
if(isset($_REQUEST['empGroup'])){
    $empGroup=$_REQUEST['empGroup'];
}
$statement='';

$roleQ="SELECT * FROM formspic WHERE fldEmployeeNum='$empNum'";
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
    }
}
else{
    $approvers=$kdtPresident;
}

echo $approvers;
?>