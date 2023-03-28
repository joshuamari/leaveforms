<?php

//Check if Folder and File Name Exists

if(file_exists("../Uploads") == false){
    mkdir("../Uploads");
}
if(file_exists("../Uploads/$eid") == false){ //not exist to
    mkdir("../Uploads/$eid");

}
if(file_exists("../Uploads/$eid/$sDate") == false){ //not exist to
    mkdir("../Uploads/$eid/$sDate");
}


if(ISSET($_FILES['fPath'])){
    $file_namepart2 = $fRawPath; //set upload file name
    $file_tmppart2 = $_FILES['fPath']['tmp_name'];//define temporary path
    $upload_dirRep = "../Uploads/$eid/$sDate/"; //set where to upload
    if(file_exists("../Uploads/$eid/$sDate/$upload_dirRep.$file_namepart2") == false){
        move_uploaded_file($file_tmppart2,$upload_dirRep.$file_namepart2); //upload
    }
    else{
        $insert=FALSE;
    }
}



?>