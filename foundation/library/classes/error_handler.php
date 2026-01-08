<?php

function handleErrorLog($errno, $errstr, $errfile, $errline) 
{
    $logDir = __DIR__ . '/logs'; // Directory where the logs will be stored
    $logFile = $logDir . '/error_log.txt'; // The log file
    
    // Make sure the logs directory exists; if not, create it
    if (!is_dir($logDir)) 
	{
        mkdir($logDir, 0777, true); // Create the 'logs' directory if it doesn't exist
    }

    // Make sure the log file exists; if not, create it
    if (!file_exists($logFile)) 
	{
        touch($logFile); // Create the log file if it doesn't exist
    }

    // Log the error details
    $log = "[" . date("Y-m-d H:i:s") . "] ";
    $log .= "Error: [$errno] $errstr in $errfile on line $errline\n";
    
    // Append the log message to the error log file
    error_log($log, 3, $logFile);

    // Use dynamic base URL for portability
    // $baseUrl = $_SERVER['REQUEST_SCHEME'] . '://' . $_SERVER['HTTP_HOST'];
    // header("Location: {$baseUrl}/website/404.php");
    // exit();

    // Redirect to custom 404 page
    header("Location: {$_SESSION['website_url']}/404.php");
    exit();
}

// Optional: Handle fatal errors too
function handleShutdown() 
{
    $error = error_get_last();
    // Check if there is an error and if it is a fatal error (E_ERROR, E_USER_ERROR, etc.)
    if ($error !== NULL && in_array($error['type'], [E_ERROR, E_USER_ERROR, E_CORE_ERROR, E_COMPILE_ERROR])) 
	{
        handleErrorLog($error['type'], $error['message'], $error['file'], $error['line']);
    }
}

?>