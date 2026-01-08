<?php
@session_start();
include_once("restricted.php");
include_once("customerquoteclass.php");

// dump($_REQUEST);
$actionType =   isset($_REQUEST['actionType']) ? $_REQUEST['actionType'] : '';
$quoteUID    =   isset($_REQUEST['quoteUID']) ? $_REQUEST['quoteUID'] : '';

if(!isset($customerQuoteClass))
{
	$customerQuoteClass     =   new CustomerQuote;
}

if(empty($actionType))
{
    $customerQuoteClass->index(); 
}

if(!empty($actionType) && $actionType == 'create')
{
    $customerQuoteClass->create($quoteUID); 
}
if(!empty($actionType) && $actionType == 'quoteAction')
{
    $customerQuoteClass->action($_POST); 
}
?>

