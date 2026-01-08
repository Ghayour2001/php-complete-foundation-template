<?php
include_once("restricted.php");

$id = $_POST['id'] ?? ''; 

$contactheading      = $_POST['contactheading'] ?? '';
$contactsubheading   = $_POST['contactsubheading'] ?? '';
$oldBackground       = $_POST['oldcontactbackgroundimg'] ?? '';

// ✅ Validation
if (empty($contactheading)) 
{
    msg(4, "Heading is required");
    exit;
}
if (empty($contactsubheading)) 
{
    msg(4, "Sub heading is required");
    exit;
}

// ✅ Handle file upload
$uploadDir              =   $_SESSION['websiteupload_path'] . '/contact/';
$contactbackgroundimg   =   uploadFile('contactbackgroundimg', $uploadDir, $oldBackground);

// ✅ Fields & values
 $fields = array(
        'contactheading',
        'contactsubheading',
        'contactbackgroundimg',
        'updated_by',
        'updated_at'
    );
    $values = array(
        $contactheading,
        $contactsubheading,
        $contactbackgroundimg,
        $addressbookid ?? null,
        date('Y-m-d H:i:s')
    );

// ✅ Insert or Update
if (!empty($id)) 
{

    $AccessDB->updateRecord('tblcontactus', $fields, $values, "pkcontactid = :pkcontactid", array('pkcontactid' => $id));
} 
else 
{
    $id = $AccessDB->insertRecord('tblcontactus', $fields, $values);
}

msg(2, "Record saved successfully");
?>
