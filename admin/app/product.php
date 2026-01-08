<?php
@session_start();
include_once("restricted.php");
include_once("productclass.php");

// dump($_REQUEST);
$actionType                 =   isset($_REQUEST['actionType']) ? $_REQUEST['actionType'] : '';
$productUID                 =   isset($_REQUEST['productUID']) ? $_REQUEST['productUID'] : '';
$productSpecificationUID    =   isset($_REQUEST['productSpecificationUID']) ? $_REQUEST['productSpecificationUID'] : '';
$productCareUID             =   isset($_REQUEST['productCareUID']) ? $_REQUEST['productCareUID'] : '';
$productFeatureUID          =   isset($_REQUEST['productFeatureUID']) ? $_REQUEST['productFeatureUID'] : '';
$productAttachmentUID       =   isset($_REQUEST['productAttachmentUID']) ? $_REQUEST['productAttachmentUID'] : '';

if(!isset($ProductClass))
{
	$productClass 	= 	new ProductClass;
}

if(empty($actionType))
{
    $productClass->getProducts(); 
}

if(!empty($actionType) && $actionType == 'productForm')
{
    $productClass->productForm($productUID); 
}

if(!empty($actionType) && $actionType == 'productAttachmentUpload')
{
    $productClass->productAttachmentUpload($_POST); 
}

if(!empty($actionType) && $actionType == 'productAction')
{
    $productClass->productAction($_POST); 
}
if(!empty($actionType) && $actionType == 'deleteProduct')
{
    $productClass->deleteProduct($productUID); 
}
if(!empty($actionType) && $actionType == 'productAttachments')
{
    $productClass->productAttachments(); 
}
if(!empty($actionType) && $actionType == 'productAttachmentDelete')
{
    $productClass->productAttachmentDelete($productAttachmentUID); 
}

/* Product Care */

if(!empty($actionType) && $actionType == 'productCareForm')
{
    $productClass->productCareForm($productCareUID); 
}
if(!empty($actionType) && $actionType == 'productCareAction')
{
    $productClass->productCareAction($_POST); 
}
if(!empty($actionType) && $actionType == 'productCareList')
{
    $productClass->productCareList(); 
}

if(!empty($actionType) && $actionType == 'productCareDelete')
{
    //dump($_REQUEST);
    $productClass->productCareDelete($productCareUID); 
}

/* Product Specifications */
if(!empty($actionType) && $actionType == 'productSpecificationList')
{
    $productClass->productSpecificationsList(); 
}
if(!empty($actionType) && $actionType == 'productSpecificationForm')
{
   // dump($_REQUEST);
    $productClass->productSpecificationForm($productSpecificationUID); 
}
if(!empty($actionType) && $actionType == 'productSpecificationAction')
{
    $productClass->productSpecificationAction($_POST); 
}
if(!empty($actionType) && $actionType == 'productSpecificationDelete')
{
    $productClass->productSpecificationDelete($productSpecificationUID); 
}



/* Product Features */
if(!empty($actionType) && $actionType == 'productFeatureList')
{
    $productClass->productFeatureList(); 
}
if(!empty($actionType) && $actionType == 'productFeatureForm')
{
   // dump($_REQUEST);
    $productClass->productFeatureForm($productFeatureUID); 
}
if(!empty($actionType) && $actionType == 'productFeatureAction')
{
    $productClass->productFeatureAction($_POST); 
}
if(!empty($actionType) && $actionType == 'productFeatureDelete')
{
    $productClass->productFeatureDelete($productFeatureUID); 
}



