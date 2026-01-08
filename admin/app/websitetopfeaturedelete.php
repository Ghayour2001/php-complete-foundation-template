<?php
include_once("restricted.php");

// Delete request
if (!empty($_POST['pktopfeatureid']))     
{
    $pktopfeatureid = $_POST['pktopfeatureid'];
    $AccessDB->deleteRecords('tbltopfeature', "pktopfeatureid = :id", ['id' => $pktopfeatureid]);
    msg(2,'Feature deleted successfully!');
}
?>
