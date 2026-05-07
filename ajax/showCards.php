<?php
#region Require Database Connections
require_once '../Includes/formsdb.php';
require_once '../Includes/dbconnectkdtph.php';
#endregion
#region Set Timezone
date_default_timezone_set('Asia/Manila');
#endregion
#region Initizalize Variables

$empNum = '';
if (isset($_REQUEST['empNum'])) {
    $empNum = $_REQUEST['empNum'];
}
$empRole = '';
if (isset($_REQUEST['empRole'])) {
    $empRole = $_REQUEST['empRole'];
}
// $empNum= '10';
$homeCard = 'all';
if (isset($_REQUEST['homeCard'])) {
    $homeCard = $_REQUEST['homeCard'];
}
$approvers = '';
if (isset($_REQUEST['approvers'])) {
    $approvers = $_REQUEST['approvers'];
}
$output = "<div class='d-flex flex-column justify-content-center align-items-center'>
<img  src='images/wind.png'><br><br><h2 class='my-3' style='color:#5c6671;' >You have no Requested Form</h2>
</div>";

#endregion

#region Main

$formsQ = "SELECT * FROM leave_info WHERE l_eid=$empNum ORDER BY l_file DESC";
$memStmt = $conn->query($formsQ);
$memArr = $memStmt->fetchAll();
if (count($memArr) > 0) {
    $output = "";
    foreach ($memArr as $mem) {
        // $l_stat=$mem['l_status'];
        $l_file = $mem['l_file'];
        $inpId = $mem['l_id'];

        $status = "";




        $grpQ = "SELECT fldGroup FROM emp_prof WHERE fldEmployeeNum=:empNum";
        $grpStmt = $connkdt->prepare($grpQ);
        $grpStmt->execute([':empNum' => $empNum]);
        $empGroup = $grpStmt->fetchColumn(); //get group nung nagleave
        checkStatus($inpId);

        $P1Arr = array();
        $P2Arr = array();
        $P3Arr = array();
        $P4Arr = array();
        $P = '';
        $statement = '';
        $roleQ = "SELECT * FROM formspic WHERE fldEmployeeNum='$empNum'";
        $roleStmt = $connkdt->query($roleQ);
        $arrRole = $roleStmt->fetchAll();

        if (count($arrRole) > 0) {
            foreach ($arrRole as $roles) {
                $role = $roles['fldRole'];
            }
            $statement = " AND fldRole>$role";
        }
        $approversQ = "SELECT * FROM `formspic` WHERE fldGroups LIKE '%$empGroup%' $statement";
        $approversStmt = $connkdt->query($approversQ);
        $arrApprover = $approversStmt->fetchAll();
        if (count($arrApprover) > 0) {
            foreach ($arrApprover as $app) {
                // array_push($approvers,$app['fldEmployeeNum']);
                if ($app['fldRole'] == 1) {
                    array_push($P1Arr, $app['fldEmployeeNum']);
                }
                if ($app['fldRole'] == 2) {
                    array_push($P2Arr, $app['fldEmployeeNum']);
                }
                if ($app['fldRole'] == 3) {
                    array_push($P3Arr, $app['fldEmployeeNum']);
                }
                if ($app['fldRole'] == 4) {
                    array_push($P4Arr, $app['fldEmployeeNum']);
                }
            }
        } else {
            $P = $kdtPresident;
        }

        $aCountQ = "SELECT COUNT(DISTINCT fldRole) FROM formspic WHERE fldGroups LIKE '%$empGroup%' $statement";
        $aCountStmt = $connkdt->query($aCountQ);
        $approverCount = $aCountStmt->fetchColumn();
        if ($approverCount == 0) {
            $approverCount = 1;
        }
        $aWidth = 100 / $approverCount;
        $addString = '';

        if (count($P1Arr) > 0) {
            $countP1 = 0;
            foreach ($P1Arr as $P1) {
                if ($countP1 == 0) {
                    $test = "<span class='border border-warning d-flex
                        justify-content-center align-items-center'
                        style='height: 40px; width: 40px; border-radius: 50%'>
                        <p class='m-0 fw-semibold'>?</p>
                    </span>";
                    $statQ = "SELECT fldAccept,fldRemarks FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P1'";
                    $statStmt = $conn->query($statQ);
                    if ($statStmt->rowCount() > 0) {
                        $statArr = $statStmt->fetchAll();
                        $stat = "";
                        $remarks = NULL;
                        foreach ($statArr as $statInfo) {
                            $stat = $statInfo['fldAccept'];
                            $remarks = $statInfo['fldRemarks'];
                        }
                        $p1NameQ = "SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P1'";
                        $p1NameStmt = $connkdt->query($p1NameQ);
                        $p1Name = $p1NameStmt->fetchColumn();
                        switch ($stat) {
                            case "0":
                                $test = "<span class='bg-danger d-flex
                                             justify-content-center align-items-center'
                                             data-bs-toggle='tooltip' data-bs-placement='bottom' title='$remarks' 
                                             style='height: 40px; width: 40px; border-radius: 50%'>
                                             <p class='m-0 fw-semibold text-light'>$P1</p>
                                             </span>";
                                break;
                            case "1":
                                $test = "<span class='bg-success d-flex
                                             justify-content-center align-items-center'
                                             data-bs-toggle='tooltip' data-bs-placement='bottom' title='Accepted by $p1Name' 
                                             style='height: 40px; width: 40px; border-radius: 50%'>
                                             <p class='m-0 fw-semibold text-light'>$P1</p>
                                             </span>";
                                break;
                        }
                        $countP1++;
                    }
                }
            }
            $addString .= $test;
        }
        if (count($P2Arr) > 0) {
            $countP2 = 0;
            foreach ($P2Arr as $P2) {
                if ($countP2 == 0) {
                    $test = "<span class='border border-warning d-flex
                        justify-content-center align-items-center'
                        style='height: 40px; width: 40px; border-radius: 50%'>
                        <p class='m-0 fw-semibold'>?</p>
                    </span>";
                    $statQ = "SELECT fldAccept,fldRemarks FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P2'";
                    $statStmt = $conn->query($statQ);
                    if ($statStmt->rowCount() > 0) {
                        $statArr = $statStmt->fetchAll();
                        $stat = "";
                        $remarks = NULL;
                        foreach ($statArr as $statInfo) {
                            $stat = $statInfo['fldAccept'];
                            $remarks = $statInfo['fldRemarks'];
                        }
                        $p2NameQ = "SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P2'";
                        $p2NameStmt = $connkdt->query($p2NameQ);
                        $p2Name = $p2NameStmt->fetchColumn();
                        switch ($stat) {
                            case "0":
                                $test = "<span class='bg-danger d-flex
                                    justify-content-center align-items-center'
                                    data-bs-toggle='tooltip' data-bs-placement='bottom' title='$remarks' 
                                    style='height: 40px; width: 40px; border-radius: 50%'>
                                    <p class='m-0 fw-semibold text-light'>$P2</p>
                                    </span>";
                                break;
                            case "1":
                                $test = "<span class='bg-success d-flex
                                    justify-content-center align-items-center'
                                    data-bs-toggle='tooltip' data-bs-placement='bottom' title='Accepted by $p2Name' 
                                    style='height: 40px; width: 40px; border-radius: 50%'>
                                    <p class='m-0 fw-semibold text-light'>$P2</p>
                                    </span>";
                                break;
                        }
                        $countP2++;
                    }
                }
            }
            $addString .= $test;
        }
        if (count($P3Arr) > 0) {
            $countP3 = 0;
            foreach ($P3Arr as $P3) {
                if ($countP3 == 0) {
                    $test = "<span class='border border-warning d-flex
                        justify-content-center align-items-center'
                        style='height: 40px; width: 40px; border-radius: 50%'>
                        <p class='m-0 fw-semibold'>?</p>
                    </span>";
                    $statQ = "SELECT fldAccept,fldRemarks FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P3'";
                    $statStmt = $conn->query($statQ);
                    if ($statStmt->rowCount() > 0) {
                        $statArr = $statStmt->fetchAll();
                        $stat = "";
                        $remarks = NULL;
                        foreach ($statArr as $statInfo) {
                            $stat = $statInfo['fldAccept'];
                            $remarks = $statInfo['fldRemarks'];
                        }
                        $p3NameQ = "SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P3'";
                        $p3NameStmt = $connkdt->query($p3NameQ);
                        $p3Name = $p3NameStmt->fetchColumn();
                        switch ($stat) {
                            case "0":
                                $test = "<span class='bg-danger d-flex
                                    justify-content-center align-items-center'
                                    data-bs-toggle='tooltip' data-bs-placement='bottom' title='$remarks' 
                                    style='height: 40px; width: 40px; border-radius: 50%'>
                                    <p class='m-0 fw-semibold text-light'>$P3</p>
                                    </span>";
                                break;
                            case "1":
                                $test = "<span class='bg-success d-flex
                                    justify-content-center align-items-center'
                                    data-bs-toggle='tooltip' data-bs-placement='bottom' title='Accepted by $p3Name' 
                                    style='height: 40px; width: 40px; border-radius: 50%'>
                                    <p class='m-0 fw-semibold text-light'>$P3</p>
                                    </span>";
                                break;
                        }
                        $countP3++;
                    }
                }
            }
            $addString .= $test;
        }
        if (count($P4Arr) > 0) {
            $countP4 = 0;
            foreach ($P4Arr as $P4) {
                if ($countP4 == 0) {
                    $test = "<span class='border border-warning d-flex
                        justify-content-center align-items-center'
                        style='height: 40px; width: 40px; border-radius: 50%'>
                        <p class='m-0 fw-semibold'>?</p>
                    </span>";
                    $statQ = "SELECT fldAccept,fldRemarks FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P4'";
                    $statStmt = $conn->query($statQ);
                    if ($statStmt->rowCount() > 0) {
                        $statArr = $statStmt->fetchAll();
                        $stat = "";
                        $remarks = NULL;
                        foreach ($statArr as $statInfo) {
                            $stat = $statInfo['fldAccept'];
                            $remarks = $statInfo['fldRemarks'];
                        }
                        $p4NameQ = "SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P4'";
                        $p4NameStmt = $connkdt->query($p4NameQ);
                        $p4Name = $p4NameStmt->fetchColumn();
                        switch ($stat) {
                            case "0":
                                $test = "<span class='bg-danger d-flex
                                    justify-content-center align-items-center'
                                    data-bs-toggle='tooltip' data-bs-placement='bottom' title='$remarks' 
                                    style='height: 40px; width: 40px; border-radius: 50%'>
                                    <p class='m-0 fw-semibold text-light'>$P4</p>
                                    </span>";
                                break;
                            case "1":
                                $test = "<span class='bg-success d-flex
                                    justify-content-center align-items-center'
                                    data-bs-toggle='tooltip' data-bs-placement='bottom' title='Accepted by $p4Name' 
                                    style='height: 40px; width: 40px; border-radius: 50%'>
                                    <p class='m-0 fw-semibold text-light'>$P4</p>
                                    </span>";
                                break;
                        }
                        $countP4++;
                    }
                }
            }
            $addString .= $test;
        }
        if (!empty($P)) {
            $test = "<span class='border border-warning d-flex
                justify-content-center align-items-center'
                style='height: 40px; width: 40px; border-radius: 50%'>
                <p class='m-0 fw-semibold'>?</p>
                </span>";
            $statQ = "SELECT fldAccept,fldRemarks FROM leave_accept WHERE fldLeaveID='$inpId' AND fldEmployeeNum='$P'";
            $statStmt = $conn->query($statQ);
            if ($statStmt->rowCount() > 0) {
                $statArr = $statStmt->fetchAll();
                $stat = "";
                $remarks = NULL;
                foreach ($statArr as $statInfo) {
                    $stat = $statInfo['fldAccept'];
                    $remarks = $statInfo['fldRemarks'];
                }
                $pNameQ = "SELECT CONCAT(fldFirstname,' ',fldSurname) AS ename FROM emp_prof WHERE fldEmployeeNum='$P'";
                $pNameStmt = $connkdt->query($pNameQ);
                $pName = $pNameStmt->fetchColumn();
                switch ($stat) {
                    case "0":
                        $test = "<span class='bg-danger d-flex
                                    justify-content-center align-items-center'
                                    data-bs-toggle='tooltip' data-bs-placement='bottom' title='$remarks' 
                                    style='height: 40px; width: 40px; border-radius: 50%'>
                                    <p class='m-0 fw-semibold text-light'>$P</p>
                                    </span>";
                        break;
                    case "1":
                        $test = "<span class='bg-success d-flex
                                    justify-content-center align-items-center'
                                    data-bs-toggle='tooltip' data-bs-placement='bottom' title='Accepted by $pName' 
                                    style='height: 40px; width: 40px; border-radius: 50%'>
                                    <p class='m-0 fw-semibold text-light'>$P</p>
                                    </span>";
                        break;
                }
            }

            $addString .= $test;
        }


        $output .= "<div class='card col-3  d-flex  justify-content-start shadow'>
            <div class='imgLogo'>
                <i class='bx bx-book-alt'></i>
            </div>
            <div class='content'>
                <div class='details'>
                    <h3 class='mb-2'>Leave Application<br>
                    " . $status . "</h3>
                    <div class='data pt-4'>
                        <h3>Date filed:<span>" . $l_file . "</span></h3>
                        
                    </div>
                    <br>
                    <hr>
                    <div class='checkers d-flex justify-content-center'>
                        " . $addString . "
                    </div>
                </div>
                
            
            </div>
            </div>";
    }
}
echo $output;


#endregion
#region function
function checkStatus($lid)
{
    global $status;
    global $conn;
    $status = "<span class='badge bg-warning'>Pending</span>";
    $accpt = 0;
    $deny = 0;
    $req = getRequired();
    $accptQ = "SELECT * FROM leave_accept WHERE fldLeaveID='$lid'";
    $accptStmt = $conn->query($accptQ);
    $arr = $accptStmt->fetchAll();
    foreach ($arr as $linfo) {
        $stat = $linfo['fldAccept'];
        switch ($stat) {
            case "0":
                $deny++;
                break;
            case "1":
                $accpt++;
                break;
        }
    }
    if ($deny >= $req) {
        $status = "<span class='badge bg-danger'>Rejected</span>";
    }
    if ($accpt >= $req) {
        $status = "<span class='badge bg-success'>Accepted</span>";
    }
    $confQ = "SELECT l_remarks FROM leave_info WHERE l_id='$lid'";
    $confStmt = $conn->query($confQ);
    $conf = $confStmt->fetchColumn();
    if ($conf == 1) {
        $status = "<span class='badge bg-success' data-sid='$lid'>Accepted</span>";
    }
}
function getRequired()
{
    global $empRole;
    global $empGroup;
    // Special rule: KRM only requires P3 approval
    if ($empGroup == 'KRM') {
        return 1;
    }
    #region temporary condition
    #region old array
    // $nonP3=['ENV','CEM','ETCL','MIL','MPM'];
    // $nonP2=['ACT','ADM','CIV','CRY','PIP','TEG'];
    #endregion
    #region dm sir brix
    // $nonP3 = [];
    // $nonP2 = ['ACT', 'ADM', 'CIV', 'CRY', 'CHE', 'EE', 'PIP'];
    #endregion
    #region may 2024 new org
    $nonP3 = [];
    $nonP2 = ['ACT', 'ADM', 'CIV', 'CRY', 'CHE', 'EE', 'PIP', 'CEM', 'DXT', 'ETCL', 'MPM', 'MIL'];
    #endregion
    if (in_array($empGroup, $nonP3) || in_array($empGroup, $nonP2)) {
        $mgaOne = ["1", "2", "3", "4"];
    } else {
        $mgaOne = ["2", "3", "4"];
    }
    $required = 2;
    if (in_array($empRole, $mgaOne)) {
        $required = 1;
    }
    #endregion
    #region revert original
    // $mgaOne=["2","3","4"];
    // $required=2;
    // if(in_array($empRole,$mgaOne)){
    //     $required=1;
    // }
    // return $required;
    #endregion
    return $required;
}
#endregion
