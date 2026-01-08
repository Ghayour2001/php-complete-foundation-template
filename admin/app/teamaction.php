<?php
include_once("restricted.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    msg(4, "Invalid request method");
    exit;
}

$name        = $_POST['name'] ?? '';
$designation = $_POST['designation'] ?? '';
$status      = $_POST['status'] ?? '';
$facebook    = $_POST['facebook'] ?? '';
$twitter     = $_POST['twitter'] ?? '';
$instagram   = $_POST['instagram'] ?? '';
$pkteamid    = $_POST['pkteamid'] ?? null;
$oldimage    = $_POST['oldimage'] ?? '';

// Validation
if (empty($name)) 
{ 
    msg(4,"Name is required."); 
    exit; 
}

if (empty($designation)) 
{ 
    msg(4,"Designation is required."); 
    exit;
}
if ($status == "") 
{ 
    msg(4,"Status is required."); 
    exit;
}

// File Upload
$uploadDir = $_SESSION['websiteupload_path'].'/team/';
$image     = uploadFile('image', $uploadDir, $oldimage);

// Fields & Values
$fields = ['name','designation','facebook','twitter','instagram','status','image','updated_by','updated_at'];
$values = [$name,$designation,$facebook,$twitter,$instagram,$status,$image,$addressbookid ?? null,date('Y-m-d H:i:s')];

if(!empty($pkteamid)){
    $AccessDB->updateRecord('tblteam',$fields,$values,"pkteamid = :pkteamid",['pkteamid'=>$pkteamid]);
}else{
    $fields[] = 'created_by';
    $fields[] = 'created_at';
    $values[] = $addressbookid ?? null;
    $values[] = date('Y-m-d H:i:s');
    $AccessDB->insertRecord('tblteam',$fields,$values);
}

msg(2,"Team member saved successfully");
?>
