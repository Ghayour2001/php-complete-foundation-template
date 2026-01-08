<?php
include_once("restricted.php");
// dump($_REQUEST);
$pkteamid = $_REQUEST['id'] ?? null;

if (!empty($pkteamid)) 
{
    // Delete the team member safely
    $AccessDB->deleteRecords("tblteam", "pkteamid = '$pkteamid'");
    
    msg(2, "Team member deleted successfully");
} 
else 
{
    msg(4, "Invalid request: No team ID provided");
}
