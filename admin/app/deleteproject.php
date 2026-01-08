<?php
include_once("restricted.php");

$pkprojectid = $_REQUEST['id'] ?? null;

if (!empty($pkprojectid)) 
{
    // Delete the record safely
    $AccessDB->deleteRecords("tblprojects", "pkprojectid = '$pkprojectid'");
    
    msg(2, "Record deleted successfully");
} 
else 
{
    msg(4, "Invalid request: No project ID provided");
}
