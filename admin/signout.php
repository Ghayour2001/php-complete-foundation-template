<?php
require_once("config.php");
require_once("settings.php");
require_once($_SESSION['library_path']."classes/unrestricted.php");
//echo "cookies".$_COOKIE['rememberme'];
@session_start();
$maintenance	=	$_REQUEST['maintenance'];
//------------Code of Daily log in user Logout start-----------
setcookie('rememberme','', time()+(86400*30), "/");
setcookie("rememberme",'', time()-3600);
$system_url		=	$_SESSION['system_url'];

//If Admin or Admin Staff clock in for Paid User
$dateTime	=	date("Y-m-d H:i:s");

session_destroy();
if($maintenance == 1)
{
	header("Location:maintenance.php");
}
else
{
	header("Location:".$system_url."login.php");
}
exit;