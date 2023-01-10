<?php
#region Database Connection
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Initialize Variable
$eNum= '';
if (isset($_REQUEST['eNum'])) {
    $eNum = $_REQUEST['eNum'];
}
$top = $_REQUEST['top'];
$statusStatement='';
switch ($top){
    case "1":
        // $statusStatement=" AND l_status LIKE '%1_$eNum%'"; 
        $statusStatement = <<<EOD
        AND l_status LIKE '%1_$eNum"%'
        EOD;
        break;
    case "0":
        // $statusStatement=" AND l_status LIKE '%0_$eNum%'"; 
        $statusStatement = <<<EOD
        AND l_status LIKE '%0_$eNum"%'
        EOD;
        break;
    case "2":
        // $statusStatement=" AND (l_status NOT LIKE '%$eNum%' OR l_status='')"; 
        $statusStatement = <<<EOD
        AND (l_status NOT LIKE '%$eNum"%' OR l_status='')
        EOD;
        break;
}
$output = "";
$empRole= '';
if (isset($_REQUEST['empRole'])) {
    $empRole = $_REQUEST['empRole'];
}
$groupsKo=array();
$myGroups="(";
$myGroupsQ="SELECT fldGroups FROM formspic WHERE fldEmployeeNum='$eNum'";
$myGroupsStmt=$connkdt->query($myGroupsQ);
if($myGroupsStmt->rowCount()>0){
    $myGroupsSerial=$myGroupsStmt->fetchColumn();
    $groupsKo=unserialize($myGroupsSerial);
        foreach($groupsKo AS $grps){
            $myGroups.="'".$grps."',";
        }
    
    $myGroups=rtrim($myGroups,',');
    $myGroups.=")";
}

$dbList="(";
if($eNum==$kdtPresident){
    $mgaSMQ="SELECT * FROM formspic WHERE fldRole=4";
    $mgaSMStmt=$connkdt->query($mgaSMQ);
    $arrMgaSM=$mgaSMStmt->fetchAll();
    foreach($arrMgaSM AS $mgaSM){
        $dbList.="'".$mgaSM['fldEmployeeNum']."',";
    }
}
else{
    $mgaEmpQ="SELECT * FROM emp_prof WHERE fldEmployeeNum NOT IN (SELECT fldEmployeeNum FROM formspic WHERE fldRole>='$empRole') AND fldGroup IN $myGroups";
    $mgaEmpStmt=$connkdt->query($mgaEmpQ);
    $mgaEmpArr=$mgaEmpStmt->fetchAll();
    foreach($mgaEmpArr AS $mgaEmp){
        $dbList.="'".$mgaEmp['fldEmployeeNum']."',";
    }
}
$dbList=rtrim($dbList,",");
$dbList.=")";
#endregion
#region Query Count
$insertQuery = "SELECT COUNT(*) FROM leave_info WHERE  l_eid IN $dbList $statusStatement";
$insertStmt=$conn->query($insertQuery);
$output = $insertStmt->fetchColumn();
#endregion
echo $output;
?>