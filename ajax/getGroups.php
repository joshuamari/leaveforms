<?php
include '../Includes/dbconnectkdtph.php';
$output='';
$groupsQuery= "SELECT * FROM kdtbu WHERE fldDepartment<>'' AND fldBU<>'SHI' ORDER BY fldBU";
$groupsStmt = $connkdt->query($groupsQuery);
while($rowgrp = $groupsStmt->fetch()){
    $output.='<option>'.$rowgrp['fldBU'].'</option>';
}
echo $output;
?>