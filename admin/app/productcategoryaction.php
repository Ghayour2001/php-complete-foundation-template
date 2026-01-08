<?php
include_once("restricted.php");
//  dump($_POST,1);
// $addressbookid   =   $_SESSION['addressbookid'];
if(empty($name))
{
    msg(4,"Name is required.");
}
if(empty($slug))
{
    msg(4,"Slug is required.");
}
if(empty($description))
{
    msg(4,"Description is required.");
}

$fields = array('fkuserownerid','name','slug','description','status');
$values = array($addressbookid,$name,$slug,$description,$status);
if(!empty($id))
{
    array_push($fields,"updated_by","updated_at");
    array_push($values,$addressbookid,date("Y-m-d H:i:s"));
    // Update existing record
    $AccessDB->updateRecord('tblcategories', $fields, $values, "pkcategoryid='$id'");
    msg(2,"Product category updated successfully.");
}
else
{
    $uid    =   $AccessDB->generateuid('tblcategories',20,'uid');
    array_push($fields,"uid","created_by","created_at");
    array_push($values,$uid,$addressbookid,date("Y-m-d H:i:s"));
    // Insert new record
    $AccessDB->insertRecord('tblcategories', $fields, $values);
    msg(2,"Product category added successfully.");
}