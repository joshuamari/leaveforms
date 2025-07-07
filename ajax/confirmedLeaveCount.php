<?php
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';

#region Set Timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region initialize variables
$sort = '';
if (isset($_REQUEST['sort'])) {
    $sort = $_REQUEST['sort'];
}
$sortENum = 'ASC';
if ($sort == 1) {
    $sortENum = 'DESC';
}

$search = '';
if (isset($_REQUEST['search'])) {
    $search = $_REQUEST['search'];
}
$grpStatement = '';
$eGrp = '';
if (!empty($_REQUEST['eGrp'])) {
    $eGrp = $_REQUEST['eGrp'];
    if ($eGrp != "All") {
        $grpStatement = "AND fldGroup='$eGrp'";
    }
}
$output = '';
$enum = '';
$currentDate = date("Y-m-d");
#endregion

#region Main
$insertQ = "SELECT fldEmployeeNum FROM emp_prof WHERE (fldFirstname LIKE :search OR fldSurname LIKE :search) $grpStatement AND (`fldResignDate` IS NULL OR `fldResignDate` = '0000-00-00' OR `fldResignDate` > :yearMonth)";
$insertQStmt = $connkdt->prepare($insertQ);
$insertQStmt->execute([':search' => '%' . $search . '%', ':yearMonth' => $currentDate]);
$sortid = $insertQStmt->fetchAll();
if ($insertQStmt->rowCount() > 0) {
    $empList = "(";
    foreach ($sortid as $entry) {
        $empNum = $entry['fldEmployeeNum'];
        $empList .= "'$empNum',";
    }
    $empList = rtrim($empList, ",");
    $empList .= ")";

    $insertQuery = "SELECT * FROM leave_confirmation WHERE lc_eid IN $empList ORDER BY lc_eid $sortENum";
    $insertStmt = $conn->query($insertQuery);

    $arr = $insertStmt->fetchAll();
    if ($insertStmt->rowCount() > 0) {
        $count = 1;
        foreach ($arr as $entry) {

            $l_id = $entry['lc_id'];
            $l_eid = $entry['lc_eid'];
            $l_vl = $entry['lc_vl'];
            $l_sl = $entry['lc_sl'];
            $l_el = $entry['lc_el'];
            $l_mpl = $entry['lc_pml'];
            $l_ptbl = $entry['lc_ptbl'];


            $nameQ = "SELECT CONCAT(fldFirstname,' ',fldSurname) AS empName  FROM emp_prof WHERE fldEmployeeNum=$l_eid ";
            $nameStmt = $connkdt->query($nameQ);
            $names = $nameStmt->fetchColumn();

            $output .= "<tr data-sid='$l_id'>
                    <td>" . $count . "</td><td>" . $names . "</td><td>" . $l_eid . "</td><td>" . $l_vl . "</td><td>" . $l_sl . "</td><td>" . $l_el . "</td><td>" . $l_mpl . "</td><td>" . $l_ptbl . "</td>
                    <td>
                                    
                                    <button type='button' class='edit-btn col-3'
                                     data-bs-toggle='tooltip' data-bs-placement='bottom' title='Edit'>
                                        <i class='bx bx-edit'></i>
                                    </button>
                                    
                                    
                                </td>
                    </tr>";
            $count++;
        }
    } else {
        $output = "<tr class='.text-uppercase'><td colspan='13' class='p-5'><h4>No data found</h4></td></tr>";
    }
}
echo $output;
#endregion
