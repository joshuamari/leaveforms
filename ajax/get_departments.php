<?php
#region DB Connect
require_once '../Includes/dbconnectnew.php';
#endregion

#region set timezone
date_default_timezone_set('Asia/Manila');
#endregion

#region set variables
$departments = array();
#endregion

#region query
$departmentsQ = "SELECT dl.id AS dept_id, dl.name AS dept_name, gl.id AS group_id, gl.name AS group_name FROM `group_list` gl JOIN `department_list` dl ON gl.dept_id=dl.id WHERE gl.dept_id<>0";
$departmentStmt = $connew->query($departmentsQ);
$deptArr = $departmentStmt->fetchAll();
// die(json_encode($deptArr, JSON_PRETTY_PRINT));
foreach ($deptArr as $dept) {
    $dept_name = $dept['dept_name'];
    $dept_id = $dept['dept_id'];
    $grp_name = $dept['group_name'];
    $grp_id = $dept['group_id'];
    if (!isset($departments[$dept_id])) {
        $departments[$dept_id] = [
            'dept_name' => $dept_name,
            'dept_id' => $dept_id,
            'groups' => []
        ];
    }

    $departments[$dept_id]['groups'][] = [
        'group_id' => $grp_id,
        'group_name' => $grp_name
    ];
}
#endregion
$departments = array_values($departments);
echo json_encode($departments, JSON_PRETTY_PRINT);
