<?php
@session_start();
//if(@sizeof($_POST) > 0)
if(!empty($_POST))
{
	extract($_POST);
}
$msg	=	'';

if(empty($_SESSION['includes_path']))
{
	$message	=	"Sorry. but includes paths are not set up";
	header("Location: login.php?msg=$msg");
	exit;
}

//**********************************************************
/*********************************************************/
require_once($_SESSION['system_path']."settings.php");

$lib_path	=	$_SESSION['framework_path']."library/"; 

require_once($_SESSION['library_path']."classes/functions.php");	 
require_once($lib_path."classes/AccessDB.php");

// dump($_REQUEST);
if(!isset($AccessDB))
{
	$AccessDB 	= 	new AccessDB;
}

/****************************************************/
/**** Check For Valid Request Using CSRF Token ******/ 
/****************************************************/
//$csrf_token	=	"asdfa";
if (!empty($_POST) && !empty($_SESSION['CSRFtoken'])) 
{
	//dump($csrf_token);
    if (empty($csrf_token) || $csrf_token !== $_SESSION['CSRFtoken']) 
    {
        msg(4, "Security check failed: Invalid CSRF token.");
        exit;
    }
}


$systemSettings			=	$AccessDB->getRecords('system_setting','*'," 1 ");
// $maintenancemode = '';
// if(!empty($systemSettings))
// {
// 	$systemSettings			=	$systemSettings[0];
// 	$maintenancemode		=	$systemSettings['maintenancemode'];
// 	$loaderImage			=	$systemSettings['loader_image'];
// }


// if($loaderImage == "")
// {
// 	$loaderImage = "loader.gif";
// }
// if($maintenancemode == 1 && $_SESSION['groupid'] > 2)
// {
// 	header("Location: ".$_SESSION['system_url']."signout.php?maintenance=1");
// 	exit;
// }

/******************************************************/
$addressbookid				=	$_SESSION['addressbookid'];
if(empty($addressbookid))
{
	
	header("Location: ".$_SESSION['system_url']."login.php");
	exit;
}
else
{ 
	
	$loggedinUserData			=	$AccessDB->getUserData($addressbookid);
	//dump($loggedinUserData); 
	$owneraddressbookid = $loggedinUserData['fkaddressbookid'] ?? '';
	$loginFullName      = ($loggedinUserData['firstname'] ?? '') . " " . ($loggedinUserData['lastname'] ?? '');
	$groupid            = $loggedinUserData['fkgroupid'] ?? '';
	$loginuser_uid      = $loggedinUserData['uid'] ?? '';
	$loginCompanyName   = $loggedinUserData['companyname'] ?? '';
	$loginGroupName     = $loggedinUserData['groupname'] ?? '';
	$loginEmail         = $loggedinUserData['email'] ?? '';
	$loginAddress       = $loggedinUserData['address'] ?? '';
	$isauthentications  = $loggedinUserData['isauthentication'] ?? '';
	$loginZipCode       = $loggedinUserData['zip'] ?? '';
	$loginRadius        = $loggedinUserData['radius'] ?? '';
	$isBlockedCompany   = $loggedinUserData['isblocked'] ?? '';

	
	$userOwnerData       = $AccessDB->getUserData($owneraddressbookid);
	//dump($userOwnerData);

	$activesubscriptionid = $userOwnerData['fksubscriptionid']   ?? '';
	$currentpackageid     = $userOwnerData['fkpackageid']        ?? '';
	$stripecustomerid     = $userOwnerData['stripe_customer_id'] ?? '';
	$owneruid             = $userOwnerData['uid']                ?? '';
		
}

	

	
	/*
	 * Folder's creation
	 */	
	$owneruploadfolder		=	$_SESSION['upload_path']."{$owneruid}/";
	//Paths
	$ownerfolderjobs		=	$owneruploadfolder."jobs/";
			
	if (!file_exists($ownerfolderjobs)) 
	{
		@mkdir($ownerfolderjobs);
	}
	
	
	
?>			