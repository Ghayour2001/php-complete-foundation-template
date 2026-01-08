<?php
include_once("restricted.php");

$id                    = $_POST['id'] ?? '';
$happyclients          = $_POST['happyclients'] ?? '';
$happyclientslabel     = $_POST['happyclientslabel'] ?? '';
$gardenscompleted      = $_POST['gardenscompleted'] ?? '';
$gardenscompletedlabel = $_POST['gardenscompletedlabel'] ?? '';
$dedicatedstaff        = $_POST['dedicatedstaff'] ?? '';
$dedicatedstafflabel   = $_POST['dedicatedstafflabel'] ?? '';
$awardsachieved        = $_POST['awardsachieved'] ?? '';
$awardsachievedlabel   = $_POST['awardsachievedlabel'] ?? '';

$oldFactsBackgroundImage = $_POST['oldfactsbackgroundimage'];

$uploadDir = $_SESSION['websiteupload_path'] . '/facts/';
$factsBackgroundImage = uploadFile('factsbackgroundimage', $uploadDir, $oldFactsBackgroundImage);

// Prepare fields and values for database operation
$fields = array(
    'happyclients',
    'happyclientslabel',
    'gardenscompleted',
    'gardenscompletedlabel',
    'dedicatedstaff',
    'dedicatedstafflabel',
    'awardsachieved',
    'awardsachievedlabel',
    'factsbackgroundimage'
);

$values = array(
    $happyclients,
    $happyclientslabel,
    $gardenscompleted,
    $gardenscompletedlabel,
    $dedicatedstaff,
    $dedicatedstafflabel,
    $awardsachieved,
    $awardsachievedlabel,
    $factsBackgroundImage
);

// Insert or update record
if (!empty($id)) 
{
    $AccessDB->updateRecord('tblfacts', $fields, $values, "pkfactsid = :pkfactsid", array('pkfactsid' => $id));
} 
else 
{
    $id = $AccessDB->insertRecord('tblfacts', $fields, $values);
}

msg(2, "Facts section saved successfully");
