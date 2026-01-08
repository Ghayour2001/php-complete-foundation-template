<?php
$requestscheme              =   isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http';
if($requestscheme == 'http')
{
    header("LOCATION: /his/website/"); //local
}
else
{
    header("LOCATION: /website/"); // live
}

?>