<?php
// include_once("restricted.php");

// $systemsettings	=	$AccessDB->getRecords("system_setting","*","pksettingid=:pksettingid", array(":pksettingid"=>1));
// if(!empty($systemsettings))
// {
//     $systemsetting      = $systemsettings[0];
// 		$systemTitle        =	$systemsetting['system_title'];
//     $systemDescription	=	$systemsetting['system_description'];
// }
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<meta name="description" content="<?php echo $systemDescription; ?>">
<meta name="author" content="">
<?php
@session_start();
if (empty($_SESSION['CSRFtoken'])) 
{
    $_SESSION['CSRFtoken'] = bin2hex(random_bytes(32));
}
?>
<meta name="csrf-token" content="<?= $_SESSION['CSRFtoken'] ?>">
<!-- <link rel="icon" href="favicon.ico"> -->
<title><?php echo $systemTitle; ?></title>
<script>
  document.cookie = "reloadscreen=1";
</script>
<?php
require_once($_SESSION['system_path']."cssinclude.php");
?>
<style type="text/css">
.table-responsive{
  max-height:500px;  
  overflow:auto;
}
 thead tr:nth-child(1) th{
    background:#EAEAEA;
	/*#F7F9FA;*/
	border-color:#ddd !important;
    position: sticky;
    top: 0;
    z-index: 10;
  }

.systemheadercolor
{
  background-color:#f8f9fa;
}
</style>



</head>
