<?php
include_once("restricted.php");

$pkserviceid = $_REQUEST['id'] ?? null;

if (!empty($pkserviceid)) 
{
    // Delete the record safely
    $AccessDB->deleteRecords("tblservices", "pkserviceid = '$pkserviceid'");
    
    msg(2, "Record deleted successfully");
} 
else 
{
    msg(4, "Invalid request: No service ID provided");
}
