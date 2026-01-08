<?php
require_once("restricted.php");
$uid = isset($_POST['uid']) ? $_POST['uid'] : '';
// dump($uid);

if(!empty($uid))
{
    $categories   =   $AccessDB->getRecords("tblcategories,tblproducts",'*',"pkcategoryid = fkcategorieid AND tblcategories.uid = '$uid'");
    if(!empty($categories))
    {
        msg(4,'Product Category is accossiated with products.');
    }
    else
    {
        $AccessDB->deleteRecords('tblcategories', "uid='$uid'");
        msg(2,"Product category deleted successfully.");
    }
}
/*else
{
    msg(4,"Product category deletion failed.");
}*/