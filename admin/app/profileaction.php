<?php
include_once("restricted.php");
//  dump($_FILES,1);

 if (isset($_FILES['profile_image'])) 
{
    $uploadDir = $_SESSION['upload_path'] . '/profiles/';
    $uploadURL = $_SESSION['upload_url'] . '/profiles/';
    
    // Create directory if it doesn't exist
    if (!is_dir($uploadDir)) 
    {
        mkdir($uploadDir, 0755, true);
    }

    $oldImage   =   $_POST['old_image'] ?? '';
    $userImage  =   '';

    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === 0) //0 = No error
    {
        $fileTmpPath        =   $_FILES['profile_image']['tmp_name'];
        $originalFileName   =   $_FILES['profile_image']['name'];
        $fileSize           =   $_FILES['profile_image']['size'];
        $fileType           =   $_FILES['profile_image']['type'];
        $fileExt            =   strtolower(pathinfo($originalFileName, PATHINFO_EXTENSION));

        // ✅ Sanitize file name to avoid security issues
        $safeFileName       =   preg_replace("/[^a-zA-Z0-9_\-\.]/", "_", pathinfo($originalFileName, PATHINFO_FILENAME));
        $userImage          =   $safeFileName . '.' . $fileExt;
        $destPath           =   $uploadDir . $userImage;

        if (move_uploaded_file($fileTmpPath, $destPath)) 
        {
            /*if (!empty($oldImage) && file_exists($uploadDir . $oldImage))
            {
                unlink($uploadDir . $oldImage);
            }*/
        }
    }
}
if(empty($firstname))
{
    msg(4, "Firstname is required");
    exit;
}
if(empty($lastname))
{
    msg(4, "Lastname is required");
    exit;
}
// if(empty($email))
// {
//     msg(4, "Email is required");
//     exit;
// }
// // --- Email Validation ---
// if (!filter_var($email, FILTER_VALIDATE_EMAIL)) 
// {
//     msg(4, "Invalid email address");
//     exit;
// }
if(empty($phone))
{
    msg(4, "Phone is required");
    exit;
}

$fields =   array('firstname','lastname','phone','companyname','address','street','city','state','zip'); //'email',
$values =   array($firstname,$lastname,$phone,$companyname,$address,$street,$city,$state,$zip); //$email,

if(!empty($userImage))
{
    $fields[]   =   'userimage';
    $values[]   =   $userImage;
}
// dump($fields);
// dump($values,1);

$AccessDB->updateRecord("system_addressbook",$fields,$values,"pkaddressbookid =:pkaddressbookid",array("pkaddressbookid" => $userid));

msg(2, "Record updated successfully");