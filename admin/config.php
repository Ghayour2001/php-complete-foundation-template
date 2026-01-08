<?php
//error_reporting(E_ALL & ~E_NOTICE & ~E_DEPRECATED & ~E_WARNING );
define("DBHOST", "localhost");
define("DBUSER", "root");
define("DBPASS", "");
define("DBNAME", "his_db");
$dateformate				=	'%Y-%m-%d';
$systemTitle			    =	"Hytech Industrial Solutions Company";
$systemDescription		    =	"Our most trusted hardware and industrial supplies chosen by people who value strength and quality.";

$workingfolder				=	"his";
// $project_folder_name		=	"system";
$project_folder_name		=	"admin";
// $systemfoldername			=	"";
$servername					=	$_SERVER['HTTP_HOST'];
$documentroot				=	$_SERVER['DOCUMENT_ROOT'];
$requestscheme              =   isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http';

$server_url					=	"{$requestscheme}://{$servername}".str_replace("//","/", "/{$workingfolder}/");
$server_path				=	"{$documentroot}".str_replace("//","/","/$workingfolder/");

$system_url					=	$server_url.$project_folder_name."/";
$system_path		        =	$server_path.$project_folder_name."/";


// $server_path				=	"C:/xampp/htdocs/mar/";
//$server_url			    =	"http://localhost/mar/";
// $system_url				=	$server_url.$project_folder_name;
// $system_path				=	$server_path.$project_folder_name;

// $framework_url				=	$server_url."framework1/"; 
// $framework_path				=	$server_path."framework1/";

$framework_url				=	$server_url."foundation/"; 
$framework_path				=	$server_path."foundation/";

$framework_library_url		=	$framework_url."library/";
$framework_library_path		=	$framework_path."library/";

$website_url				=	$server_url.'website/';
$website_path				=	$server_path.'website/';

$websiteUpload_url			=	$website_url.'img/';
$websiteUpload_path			=	$website_path.'img/';
// $frontWebsiteURL			=	"https://mashatalruman.ae/"; 
$frontWebsiteURL			=	$website_url."index.php"; 
// $eCommmerceURL				=	""; 
date_default_timezone_set("Asia/Dubai");
define("CURRENCY_SYMBOL", "AED ");
define("DECIMAL_POINT", 2);