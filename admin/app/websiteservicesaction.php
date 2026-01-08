<?php
include_once("restricted.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') 
{
    msg(4, "Invalid request method");
    exit;
}

// Get single input values
$title              = $_POST['title'] ?? '';
$description        = $_POST['description'] ?? '';
$icon               = $_POST['icon'] ?? '';
$readmore_link      = $_POST['readmore_link'] ?? '';
$pkserviceid        = $_POST['pkserviceid'] ?? null;
$oldServiceimage    = $_POST['oldServiceimage'] ?? '';
$oldIcon            = $_POST['old_icon'] ?? ''; // hidden field for icon


// Validate required fields
if (empty($title)) 
{
    msg(4, "Service title is required.");
    exit;
}

// // Handle file upload
$uploadDir  =   $_SESSION['websiteupload_path'] . '/services/';
$filename   =   uploadFile('serviceimage', $uploadDir, $oldServiceimage);

// // Handle icon file upload
$iconUploadDir  =   $_SESSION['websiteupload_path'] . '/icon/';
$icon           =   uploadFile('icon', $iconUploadDir, $oldIcon);




// Fields and values
$fields = ['title', 'description', 'icon', 'readmore_link', 'serviceimage'];
$values = [$title, $description, $icon, $readmore_link, $filename];

// Insert or update
if (!empty($pkserviceid)) 
{
    $AccessDB->updateRecord('tblservices', $fields, $values, "pkserviceid = :pkserviceid", ['pkserviceid' => $pkserviceid]);
} 
else 
{
    $AccessDB->insertRecord('tblservices', $fields, $values);
}

msg(2, "Service saved successfully");
