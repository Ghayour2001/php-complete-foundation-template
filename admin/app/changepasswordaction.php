<?php
include_once("restricted.php");

if(empty($confirmoldpassword))
{
    msg(4, "Old password is required.");
    exit;
}
if(empty($newpassword))
{
    msg(4, "New password is required.");
    exit;
}
if(empty($confirmpassword))
{
    msg(4, "Confirm password is required.");
    exit;
}
if(!empty($newpassword) && !empty($confirmpassword))
{
    if(!empty($confirmoldpassword))
    {
        $userData           =   $AccessDB->getRecords('system_addressbook', "*", "pkaddressbookid =:id ",array(":id" => $addressbookid));
        $userData           =   !empty($userData) ? $userData[0] : [];
        $currentpassword    =   $userData['password'];
        if($confirmoldpassword !== $currentpassword) 
        {
            msg(4, "Old password is incorrect");
            exit;
        }
    }
    if($newpassword !== $confirmpassword) 
    {
        msg(4, "New password and confirm password do not match");
        exit;
    }
    // if(strlen($newpassword) < 8) 
    // {
    //     msg(4, "New password must be at least 8 characters long");
    //     exit;
    // }
    // if(!preg_match('/[0-9]/', $newpassword)) 
    // {
    //     msg(4, "New password must contain at least one number");
    //     exit;
    // }
    // if(!preg_match('/[\W_]/', $newpassword)) 
    // {
    //     msg(4, "New password must contain at least one symbol");
    //     exit;
    // }
    if($newpassword === $confirmpassword) 
    {
        $oldpassword = $newpassword;
    }
    //Update password in database
    $AccessDB->updateRecord('system_addressbook', array("password"), array($oldpassword),"pkaddressbookid =:pkaddressbookid",array("pkaddressbookid" => $addressbookid));

    msg(2, "Password changed successfully");
}
