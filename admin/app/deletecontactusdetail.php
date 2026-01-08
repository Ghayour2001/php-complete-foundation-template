<?php
session_start();
include_once("restricted.php");
// dump($_REQUEST);
$id =   $_REQUEST['id'];

$contactusDetails       =   $AccessDB->getRecords('tblcontactusdetails', "*", "pkcontactusdetailid = '$id'");
if(!empty($contactusDetails))
{
    $pkcontactusdetailid    =   $contactusDetails[0]['pkcontactusdetailid'];
    $AccessDB->deleteRecords('tblcontactusdetails',"pkcontactusdetailid = '$pkcontactusdetailid'");
    msg(2, "Data deleted successfully");
}
else
{ 
    msg(2,  "Not found");
}