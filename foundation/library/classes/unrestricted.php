<?php
@session_start();

require_once($system_path."/settings.php");
include_once($_SESSION['library_path']."classes/AccessDB.php");	
include_once($_SESSION['library_path']."classes/functions.php");	 
require_once($_SESSION['library_path']."classes/login.class.php"); 
// include_once($_SESSION['library_path']."classes/error_handler.php");
// require_once($_SESSION['library_path']."helper.php");
extract($_POST);
$AccessDB	=	new AccessDB();
$Login      =   new Login($AccessDB);

$currentFileName = basename($_SERVER['PHP_SELF']);