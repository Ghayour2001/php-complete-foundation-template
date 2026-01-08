<?php
include_once("restricted.php");

// Retrieve form data
$id                           = $_POST['id'] ?? null;
$productorder_emailaddress    = $_POST['productorder_emailaddress'] ?? '';
$productorder_emailpassword   = $_POST['productorder_emailpassword'] ?? '';
$productorder_fromname        = $_POST['productorder_fromname'] ?? '';
$productorder_isemailsend     = $_POST['productorder_isemailsend'] ?? 1;
$productorder_additionalemail = $_POST['productorder_additionalemail'] ?? '';
$productorder_ccemail         = $_POST['productorder_ccemail'] ?? '';
$productorder_bccemail        = $_POST['productorder_bccemail'] ?? '';
$contactus_emailaddress       = $_POST['contactus_emailaddress'] ?? '';
$contactus_emailpassword      = $_POST['contactus_emailpassword'] ?? '';
$contactus_fromname           = $_POST['contactus_fromname'] ?? '';
$contactus_isemailsend        = $_POST['contactus_isemailsend'] ?? 1;
$contactus_additionalemail    = $_POST['contactus_additionalemail'] ?? '';
$contactus_ccemail            = $_POST['contactus_ccemail'] ?? '';
$contactus_bccemail           = $_POST['contactus_bccemail'] ?? '';
$fkmodeid                  = $_POST['fkmodeid'] ?? '';

// Basic validation
if (empty($fkmodeid)) 
{
    msg(4, "System mode is required");
    exit;
}
if (empty($productorder_emailaddress)) 
{
    msg(4, "Email address is required");
    exit;
}
if (empty($productorder_emailpassword)) 
{       
    msg(4, "Email password is required");
    exit;
}
if (empty($productorder_fromname)) 
{
    msg(4, "From name is required");
    exit;
}
if (!filter_var($productorder_emailaddress, FILTER_VALIDATE_EMAIL)) 
{
    msg(4, "Invalid email address");
    exit;
}

// Prepare data for insert or update
$fields = [
    'productorder_emailaddress',
    'productorder_emailpassword',
    'productorder_fromname',
    'productorder_isemailsend',
    'productorder_additionalemail',
    'productorder_ccemail',
    'productorder_bccemail',
    'contactus_emailaddress',
    'contactus_emailpassword',
    'contactus_fromname',
    'contactus_isemailsend',
    'contactus_additionalemail',
    'contactus_ccemail',
    'contactus_bccemail',
    'fkmodeid',
    'updated_by',
    'updated_at'
];

$values = [
    $productorder_emailaddress,
    $productorder_emailpassword,
    $productorder_fromname,
    $productorder_isemailsend,
    $productorder_additionalemail,
    $productorder_ccemail,
    $productorder_bccemail,
    $contactus_emailaddress,
    $contactus_emailpassword,
    $contactus_fromname,
    $contactus_isemailsend,
    $contactus_additionalemail,
    $contactus_ccemail,
    $contactus_bccemail,
    $fkmodeid,
    $addressbookid,
    date("Y-m-d H:i:s")
];

// Save record
if (!empty($id)) 
{
    $AccessDB->updateRecord('system_emailsetting', $fields, $values, "pkemailsettingid = :id", ['id' => $id]);
} 
else 
{
    // Add creation fields for new record
    $emailsettingUid = $AccessDB->generateuid('system_emailsetting', 20, 'uid');
    $fields[] = 'created_by';
    $fields[] = 'created_at';
    $fields[] = 'uid';
    $values[] = $addressbookid;
    $values[] = date("Y-m-d H:i:s");
    $values[] = $emailsettingUid;

    $id = $AccessDB->insertRecord('system_emailsetting', $fields, $values);
}

msg(2, "Record saved successfully");
?>
