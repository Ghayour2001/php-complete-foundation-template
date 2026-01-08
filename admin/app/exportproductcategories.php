<?php
session_start();
include_once("restricted.php");

$productCategories = $AccessDB->getRecords("tblcategories","*","1 ORDER BY pkcategoryid DESC ");
if(!empty($productCategories))
{
    foreach($productCategories as $category)
    {
        $categoryName           =   $category['name'];
        $categorySlug           =   $category['slug'];
        $categoryDescription    =   $category['description'];
        $categoryStatus         =   $category['status'];

        if($category['status'] == 1)
        {
            $categoryStatus =   'Active';
        }
        else if($category['status'] == 0)
        {
            $categoryStatus =   'In-Active';
        }

        $csvData[] = [
            $categoryName,
            $categorySlug,
            $categoryDescription,
            $categoryStatus
        ];
    }
}
// Step 2: Open CSV output and write header
header('Content-Type: text/csv; charset=utf-8');  
header("Content-Disposition: attachment; filename=categories_" . date("d-m-Y H:i") . ".csv");  
$output = fopen('php://output', 'w');

fputcsv($output, array('Name', 'Slug', 'Description', 'Status'));

if (!empty($csvData)) 
{
    foreach ($csvData as $row) 
    {
        fputcsv($output, $row);
    }
}

fclose($output);
exit;