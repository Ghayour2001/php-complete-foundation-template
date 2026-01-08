<?php
include_once("restricted.php");

$id = $_POST['id'] ?? ''; 

// Validate required fields with specific error messages
if (empty($experienceyears)) 
{
    msg(4, "Experience years is required");
    exit;
}

if (empty($abouttitle)) 
{
    msg(4, "Main title is required");
    exit;
}
if (empty($aboutdescription)) 
{
    msg(4, "Description is required");
    exit;
}
if (empty($buttontext)) 
{
    msg(4, "Button text is required");
    exit;
}
if (empty($highlight1title)) 
{
    msg(4, "Highlight 1 title is required");
    exit;
}
if (empty($highlight1icon))
{
    msg(4, "Highlight 1 icon is required");
    exit;
}
if (empty($highlight1desc)) 
{
    msg(4, "Highlight 1 description is required");
    exit;
}
if (empty($highlight2title)) 
{
    msg(4, "Highlight 2 title is required");
    exit;
}
if (empty($highlight2icon)) 
{
    msg(4, "Highlight 2 icon is required");
    exit;
}
if (empty($highlight2desc)) 
{
    msg(4, "Highlight 2 description is required");
    exit;
}

// // Handle file upload
$uploadDir = $_SESSION['websiteupload_path'] . '/aboutus/';
$aboutusImagePath = uploadFile('aboutusimage', $uploadDir, $oldaboutusimage);


// Check for existing record (to prevent duplicates, assuming abouttitle is unique)

// Prepare fields and values for database operation
$fields = array(
    'experienceyears',
    'abouttitle',
    'aboutdescription',
    'buttontext',
    'imagepath',
    'highlight1title',
    'highlight1icon',
    'highlight1desc',
    'highlight2title',
    'highlight2icon',
    'highlight2desc'
);
$values = array(
    $experienceyears,
    $abouttitle,
    $aboutdescription,
    $buttontext,
    $aboutusImagePath,
    $highlight1title,
    $highlight1icon,
    $highlight1desc,
    $highlight2title,
    $highlight2icon,
    $highlight2desc
);

// Insert or update record
if (!empty($id)) 
{
    $AccessDB->updateRecord('tblaboutus',$fields,$values,"pkaboutusid = :pkaboutusid",array('pkaboutusid' => $id));
} 
else 
{
    $id = $AccessDB->insertRecord('tblaboutus', $fields, $values);
}

msg(2, "Record saved successfully");
?>