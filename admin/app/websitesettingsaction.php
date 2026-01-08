<?php
include_once("restricted.php");
//dump($_POST,1);
//  Validate required fields
if (empty($title)) 
{
    msg(4, "Website title is required");
    exit;
}
if (empty($email)) 
{
    msg(4, "Email is required");
    exit;
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
{
    msg(4, "Invalid email address");
    exit;
}
if (empty($info_email)) 
{
    msg(4, "Info email is required");
    exit;
}
if (!filter_var($info_email, FILTER_VALIDATE_EMAIL)) 
{
    msg(4, "Invalid info email address");
    exit;
}
if (empty($phone)) 
{
    msg(4, "Phone number is required");
    exit;
}
if (empty($address)) 
{
    msg(4, "Address is required");
    exit;
}
if(empty($footercopyrighttext))
{
    msg(4, "Copryright Text is required");
    exit;
}
//  Handle file upload (logo)
$uploadDir = $_SESSION['websiteupload_path'] . '/logos/';
$logoPath  = uploadFile('logo', $uploadDir, $oldlogo);
// dump($logoPath,1);
// if(!empty($oldlogo) && ($oldlogo != $logoPath))
// {
//     @unlink($_SESSION['websiteupload_path'] . '/logos/'.$oldlogo);
// }
//  Prepare fields and values
$fields = array('usetitlelogo','title','email','info_email','phone','address','facebookurl','instagramurl','linkedinurl','twitterurl','youtubeurl','logo','mapcenter','footercopyrighttext');

$values = array($usetitlelogo,$title,$email,$info_email,$phone,$address,$facebookurl,$instagramurl,$linkedinurl,$twitterurl,$youtubeurl,$logoPath,$mapcenter,$footercopyrighttext);
//dump($values,1);
//  Insert or update
if (!empty($id)) 
{
    $AccessDB->updateRecord('tblwebsitesettings',$fields,$values,"pkwebsitesettingid = :pkwebsitesettingid",array('pkwebsitesettingid' => $id));
} 
else 
{
    $fields[]   =   "created_by";
    $values[]   =   $addressbookid;

    $fields[]   =   "created_at";
    $values[]   =   date("Y-m-d H:i:s");

    $id = $AccessDB->insertRecord('tblwebsitesettings', $fields, $values);
}

msg(2, "Record saved successfully");
?>
