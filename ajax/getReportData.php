<?php
#region require Database Connetions
require_once '../Includes/formsdb.php';
#endregion

#region initialize variables   
$ymSel=date("Y-m");

if(isset($_REQUEST['ymSel'])){
    $ymSel=$_REQUEST['ymSel'];
}
$cutOff=0;
if(isset($_REQUEST['cutOff'])){
    $cutOff=$_REQUEST['cutOff'];
}
$memSel=array();
if(isset($_REQUEST['memSel'])){
    $memSel=$_REQUEST['memSel'];
}
#endregion

#region Query

#endregion
?>