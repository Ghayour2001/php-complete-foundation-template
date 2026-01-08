<?php
session_start();
include_once("restricted.php");
include_once("clientclass.php");

$actionType     =   isset($_REQUEST['actionType']) ? $_REQUEST['actionType'] : '';
$id             =   isset($_REQUEST['id']) ? $_REQUEST['id'] : '';

if(!isset($ClientClass))
{
	$clientClass 	= 	new ClientClass;
}

if(empty($actionType))
{
    $clientClass->index();
}

if(!empty($actionType) && $actionType == 'create')
{
    $clientClass->create($id);
}

if(!empty($actionType) && $actionType == 'action')
{
    $clientClass->action($_POST);
}

if(!empty($actionType) && $actionType == 'delete')
{
    $clientClass->delete($_POST);
}
