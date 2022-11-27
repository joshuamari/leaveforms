<?php
include '../Includes/formsdb.php';
include '../Includes/dbconnectkdtph.php';
$selMonth = $_REQUEST['selMonth'];
// $kdtDateSel = '2022-05';
$dateSel = explode('-',$selMonth);
$monthDays=cal_days_in_month(CAL_GREGORIAN,$dateSel[1],$dateSel[0]);
$dateQ=$dateSel[0].$dateSel[1];
$selGroup = $_REQUEST['selGroup'];


if(isset($_REQUEST['selMember'])){
    $selMember =$_REQUEST['selMember'];
}
else{
    $selMember=array();
}
// $kdtMems = ['212','464','465'];
// $kdtMems = ["40", "117", "221", "224", "238", "265", "296", "334", "338", "348", "352", "367", "390", "401", "404", "411", "412", "414", "415", "420", "422", "423", "425", "428", "429", "430", "432", "434", "435", "436", "437", "438", "455", "456", "459", "460", "461", "462", "463"];
$output='';

foreach($selMember as $members){
    $entryregQ="SELECT * FROM dr_2022 WHERE fldGroup='$kdtGrp' AND fldDateInt LIKE '$dateQ%' AND fldEmployee_Id='$members' ORDER BY fldDateInt";
    $entryregstmt=$conndr->query($entryregQ);
    if($entryregstmt->rowCount()>0){
        while($rowentryreg=$entryregstmt->fetch()){
            $empnumber=$rowentryreg['fldEmployee_Id'];
            $entryday=substr($rowentryreg['fldDateInt'],6);
            $entryhours=$rowentryreg['fldHour'];
            $rawproj=$rowentryreg['fldProject'];
            $entrymh=$rowentryreg['fldManhour_Type'];
            
            $rawItem=$rowentryreg['fldItem'];
            $projectindex='';
            $pKeyProj=$rawproj;
            $pKeyItem=$rawItem;
            $pKaizen="K1";
            $pOthers="O1";
            if($entrymh=='OT'){
                $pKeyProj="OT_".$rawproj;
                $pKeyItem="OT_".$rawItem;
                $pKaizen="OK1";
                $pOthers="OO1";
            }
            switch($rawproj){
                case 'KAIZEN ACTIVITY':
                    $projectindex=$pKaizen;
                    break;
                case 'TRAINING AND DEVELOPMENT':
                    $projectindex=$kdtPindex[$pKeyItem];
                    break;
                case 'GENERAL OFFICE WORK':
                    $projectindex=$kdtPindex[$pKeyItem];
                    break;
                case 'OTHERS':
                    $projectindex=$pOthers;
                    break;
                case 'LEAVE':
                    $projectindex=$kdtPindex[$pKeyItem];
                    break;
                default:
                    $projectindex=$kdtPindex[$pKeyProj];
            }
            $entryforarray=$projectindex."_".$empnumber."_".$entryday."_".$entryhours;
            array_push($allentry,$entryforarray);
        }
    }
}

echo json_encode($allentry);
?>