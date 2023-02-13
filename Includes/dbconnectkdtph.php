<?php 
$servername = "localhost";
$username = "root";
$password = "";
try {
  $connkdt = new PDO("mysql:host=localhost;dbname=kdtphdb", $username, $password);
  
} catch(PDOException $e) {
  echo "Connection failed: " . $e->getMessage();
}
if(isset($_COOKIE["userID"]))
$userHash=$_COOKIE["userID"];
else
$userHash='';


$kdtPresidentQ="SELECT DISTINCT fldEmployeeNum FROM emp_prof WHERE fldDesig='KDTP' AND fldActive=1";
$kdtPresidentStmt=$connkdt->query($kdtPresidentQ);
$kdtPresident=$kdtPresidentStmt->fetchColumn();

$kdtAdmin="121"; //MAAM ARLENE SA NGAYON

$devs=["464","465","487","10"];

$itMembers=array();
$itQ="SELECT fldEmployeeNum FROM emp_prof WHERE fldGroup='IT' AND fldActive=1";
$itStmt=$connkdt->query($itQ);
$itArr=$itStmt->fetchAll();
foreach($itArr AS $its){
  array_push($itMembers,$its['fldEmployeeNum']);
}
$actMembers=array();
$actQ="SELECT fldEmployeeNum FROM emp_prof WHERE fldGroup='ACT' AND fldActive=1";
$actStmt=$connkdt->query($actQ);
$actArr=$actStmt->fetchAll();
foreach($actArr AS $acts){
  array_push($actMembers,$acts['fldEmployeeNum']);
}
$allAccess=array();
$allAccess=array_merge($devs,$itMembers,$actMembers);
array_push($allAccess,$kdtAdmin);
array_push($allAccess,$kdtPresident);
// var_dump($allAccess);
?>

