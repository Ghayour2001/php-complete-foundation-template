<?php
@session_start();
if(empty($_SESSION['framework_path']))
{
	header("Location:../signout.php");
	exit;
}
/*if(in_array(@$_GET['pkscreenid'],array(90,93,91,95,100,111)))
{
	require_once($_SESSION['app_path']."twofactorsecurity.php");	
}*/
require_once($_SESSION['framework_path']."restricted.php");
$addressbookid	=	$_SESSION['addressbookid'];
