<?php
    require_once '../../Includes/dbconnectkdtph.php';

    $empBU =  $_REQUEST['empBU'];



    $output="";
    $insertQuery = "SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldGroup =:empBU AND fldActive = '1'";
    
    $insertStmt=$connkdt->prepare($insertQuery);
    $insertStmt->execute([':empBU'=>$empBU]);
    $arr = $insertStmt->fetchAll();

    if ($insertStmt->rowCount() > 0){
       $numberdaw = 0;
        foreach($arr as $entries){
            
            $numberdaw++;
            

            $empName = $entries['ename'];


             $output.= "<option>$empName</option>";
        }
       echo $output;
        
        }
