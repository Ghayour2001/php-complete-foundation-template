<?php
include_once("restricted.php");
// dump($_REQUEST);
$id = $_POST['id'] ?? '';
$subtitle = $_POST['subtitle'] ?? '';
$title = $_POST['title'] ?? '';
$description = $_POST['description'] ?? '';
$button_text = $_POST['button_text'] ?? '';
$button_link = $_POST['button_link'] ?? '';

$featuresData = [];
if (!empty($_POST['feature_icon'])) 
{
  foreach ($_POST['feature_icon'] as $index => $icon) 
  {
    $featuresData[] = 
    [
      'icon' => $icon,
      'title' => $_POST['feature_title'][$index] ?? ''
    ];
  }
}

$featuresJson = json_encode($featuresData);

$fields = ['subtitle','title','description','button_text','button_link','features_data'];
$values = [$subtitle,$title,$description,$button_text,$button_link,$featuresJson];

if (!empty($id)) 
{
  $AccessDB->updateRecord('tblfeatures', $fields, $values, "pkfeaturesid = '$id'");
} 
else 
{
  $id = $AccessDB->insertRecord('tblfeatures', $fields, $values);
}

msg(2, "Features Section Saved Successfully");
?>
