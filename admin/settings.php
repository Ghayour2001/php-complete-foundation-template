<?php
@session_start();
@set_time_limit(0);
ini_set('session.bug_compat_warn', 0);
ini_set('session.bug_compat_42', 0);
ini_set('max_input_vars', 25000000);

//date_default_timezone_set("America/Los_Angeles");  
$decimalplaces		=	2;
$mdateformat		=	'%a %d %b %Y';//mysql date format
$mdatetimeformat	=	'%a %d %b %Y | %H:%i:%s ';//mysql date format

/**********************Configration*******************************/
require_once('config.php');

/********************************SYSTEM AREA*****************************************/
define("ROOTURL", 			$server_url);
define("SYSTEMURL", 		$system_url);
define("SYSTEMPATH", 		$system_path);
define("APPURL", 			$system_url."app/");
define("APPPATH", 			$system_path."app/");
define("UPLOADURL", 		$system_url."app/uploads/");
define("UPLOADPATH", 		$system_path."app/uploads/");

/********************************website AREA*****************************************/

define("WEBSITE_URL",           $website_url);
define("WEBSITE_PATH",          $website_path);
define("WEBSITEUPLOAD_URL",     $websiteUpload_url);
define("WEBSITEUPLOAD_PATH",    $websiteUpload_path);

/********************************FRAMWORK AREA*****************************************/

define("FRAMEWORK_URL", 	$framework_url);
define("FRAMEWORK_PATH", 	$framework_path);
define("ASSET_URL", 		$framework_url."assets/");
define("ASSET_PATH", 		$framework_path."assets/");
define("VENDOR_URL", 		$framework_url."assets/vendors/");
define("VENDOR_PATH", 		$framework_path."assets/vendors/");
define("LIBRARY_PATH", 		$framework_library_path);//$framework_path."library/");


$_SESSION['root_url']		=	ROOTURL;
$_SESSION['app_path']		=	APPPATH;
$_SESSION['app_url']		=	APPURL;
$_SESSION['system_path']	=	SYSTEMPATH;
$_SESSION['system_url']		=	SYSTEMURL;
$_SESSION['framework_path']	=	FRAMEWORK_PATH;
$_SESSION['framework_url']	=	FRAMEWORK_URL;
$_SESSION['library_path']	=	LIBRARY_PATH;
$_SESSION['upload_path']	=	UPLOADPATH;
$_SESSION['upload_url']		=	UPLOADURL;
$_SESSION['asset_path']		=	ASSET_PATH;
$_SESSION['asset_url']		=	ASSET_URL;
$_SESSION['vendor_path']	=	VENDOR_PATH;
$_SESSION['vendor_url']		=	VENDOR_URL;

// Set website-related session variables
$_SESSION['website_url']        = WEBSITE_URL;
$_SESSION['website_path']       = WEBSITE_PATH;
$_SESSION['websiteupload_url']  = WEBSITEUPLOAD_URL;
$_SESSION['websiteupload_path'] = WEBSITEUPLOAD_PATH;



/***************************************************************************************/
$_SESSION['currency_symbol']=	CURRENCY_SYMBOL;
$_SESSION['decimal_point']	=	2;
$_SESSION['profile_image_withcrop']	=	0;