<?php
include_once("restricted.php");
//dump($_REQUEST);
// Get POST data
$id = $_POST['id'] ?? []; // array of IDs for existing features
$icon = $_POST['icon'] ?? [];
$title = $_POST['title'] ?? [];
$feature_description = $_POST['description'] ?? [];
$ordering = $_POST['ordering'] ?? [];

// Prepare data for insert/update
foreach ($icon as $index => $ic) 
{
    $fid = $id[$index] ?? ''; // existing feature ID, if any
    $fields = ['icon', 'title', 'description', 'ordering'];

    $values = 
    [
        $ic,
        $title[$index] ?? '',
        $description[$index] ?? '',
        $ordering[$index] ?? 0
    ];

    if (!empty($fid)) 
    {
        // Update existing feature
        $AccessDB->updateRecord('tbltopfeature', $fields, $values, "pktopfeatureid = :id", ['id' => $fid]);
    } 
    else 
    {
        // Insert new feature
        $AccessDB->insertRecord('tbltopfeature', $fields, $values);
    }
}

msg(2, "Top Features Saved Successfully");
?>
