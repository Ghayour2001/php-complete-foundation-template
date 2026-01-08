<?php
session_start();
include_once("restricted.php");
if($fromPage == 'leftmenu')
{
    if($isseen == 1) 
    {
        $AccessDB->updateRecord("tblcontactusdetails",array("isseen"),array(1)," isseen = 0");
        echo 'success';
    }
    else
    {
        echo 'error';
    }
}
else if($fromPage == 'contactUs')
{
    if($isread == 1)
    {
        $AccessDB->updateRecord("tblcontactusdetails",array("isread"),array(1)," isread = 0 AND pkcontactusdetailid = '$id'");
        echo 'success';
    }
    else
    {
        echo 'error';
    }
}