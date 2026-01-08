 <?php
include_once("restricted.php");
// dump($_POST,1);
//  Validate required fields

// --- Required Fields ---
if (empty($system_title)) 
{
    msg(4, "System title is required");
    exit;
}
if (empty($system_description)) 
{
    msg(4, "System description is required");
    exit;
}
if (empty($system_email)) 
{
    msg(4, "System email is required");
    exit;
}
if (empty($support_email)) 
{
    msg(4, "Support email is required");
    exit;
}
// if (empty($admin_email)) 
// {
//     msg(4, "Admin email is required");
//     exit;
// }
// if (empty($info_email)) 
// {
//     msg(4, "Info email is required");
//     exit;
// }
// --- Email Validation ---
if (!filter_var($system_email, FILTER_VALIDATE_EMAIL)) 
{
    msg(4, "Invalid system email address");
    exit;
}
if (!filter_var($support_email, FILTER_VALIDATE_EMAIL)) 
{
    msg(4, "Invalid support email address");
    exit;
}
// if (!filter_var($admin_email, FILTER_VALIDATE_EMAIL)) 
// {
//     msg(4, "Invalid admin email address");
//     exit;
// }
// if (!filter_var($info_email, FILTER_VALIDATE_EMAIL)) 
// {
//     msg(4, "Invalid info email address");
//     exit;
// }
// --- File Validation (if required) ---
if (empty($_FILES['system_logo']))
{
    msg(4, "System logo is required");
    exit;
}
if (empty($_FILES['headerlogosmall'])) 
{
    msg(4, "Header logo small is required");
    exit;
}

//  Handle file upload (logo)
$uploadDir = $_SESSION['upload_path'] . '/settings/';
$system_logo        =   uploadFile('system_logo', $uploadDir, $systemlogoold);
$headerlogosmall    =   uploadFile('headerlogosmall', $uploadDir, $headerlogosmallold);

//  Prepare fields and values
$fields = array('system_title','system_description','system_email','support_email','admin_email','info_email','system_logo','headerlogosmall','updated_by','updated_at');
$values = array($system_title,$system_description,$system_email,$support_email,$admin_email,$info_email,$system_logo,$headerlogosmall,$addressbookid,date("Y-m-d H:i:s"));

if (!empty($id)) 
{
    $AccessDB->updateRecord('system_setting',$fields,$values,"pksettingid = :pksettingid",array('pksettingid' => $id));
} 
else 
{
    $id = $AccessDB->insertRecord('system_setting', $fields, $values);
}
msg(2, "Record saved successfully");
?>
