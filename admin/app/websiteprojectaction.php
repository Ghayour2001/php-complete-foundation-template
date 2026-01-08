<?php
include_once("restricted.php");

if ($_SERVER['REQUEST_METHOD'] !== 'POST') 
{
    msg(4, "Invalid request method");
    exit;
}
// ✅ Get input values
$projecttitle	 = $_POST['projecttitle'] ?? '';
$projectdescription     = $_POST['projectdescription'] ?? '';
$status          = $_POST['status'] ?? '';
$category        = $_POST['category'] ?? 0;
$pkprojectid     = $_POST['pkprojectid'] ?? null;
$oldProjectimage = $_POST['oldprojectimage'] ?? ''; // hidden field for old image

// ✅ Validation
if (empty($projecttitle)) 
{
    msg(4, "Project title is required.");
    exit;
}
if ($status == '') 
{
    msg(4, "Project status is required.");
    exit;
}

// ✅ Handle file upload
$uploadDir      = $_SESSION['websiteupload_path'] . '/projects/';
$projectImage   = uploadFile('projectimage', $uploadDir, $oldProjectimage);

// ✅ Fields & values
$fields = ['projecttitle', 'projectdescription', 'status','category', 'projectimage', 'updated_by', 'updated_at'];
$values = [
    $projecttitle,
    $projectdescription,
    $status,
    $category,
    $projectImage,
    $addressbookid ?? null,   // logged-in user id if available
    date('Y-m-d H:i:s')
];

// ✅ Insert or Update
if (!empty($pkprojectid)) 
{
    $AccessDB->updateRecord('tblprojects', $fields, $values, "pkprojectid = :pkprojectid", ['pkprojectid' => $pkprojectid]);
} 
else 
{
    $fields[] = 'created_by';
    $fields[] = 'created_at';
    $values[] = $addressbookid ?? null;
    $values[] = date('Y-m-d H:i:s');
    $AccessDB->insertRecord('tblprojects', $fields, $values);
}

msg(2, "Project saved successfully");
?>
