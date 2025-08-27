<?php
/**
 * Error Configuration for MSP Preventivi
 */

// Prevent multiple inclusions
if (defined('ERROR_CONFIG_LOADED')) {
    return;
}
define('ERROR_CONFIG_LOADED', true);

// Set error reporting
error_reporting(E_ALL);
ini_set('display_errors', 0); // Don't display errors in browser
ini_set('display_startup_errors', 1);

// Log errors to file
$log_file = __DIR__ . '/../logs/php_errors.log';

// Ensure logs directory exists
if (!is_dir(dirname($log_file))) {
    mkdir(dirname($log_file), 0755, true);
}

ini_set('log_errors', 1);
ini_set('error_log', $log_file);

// Custom error handler
function customErrorHandler($errno, $errstr, $errfile, $errline) {
    $error_message = "[" . date('Y-m-d H:i:s') . "] PHP Error [$errno]: $errstr in $errfile on line $errline\n";
    error_log($error_message, 3, __DIR__ . '/../logs/php_errors.log');

    // Don't show errors in production unless it's a critical error
    if ($errno != E_NOTICE && $errno != E_WARNING) {
        return false; // Let PHP handle it
    }
    return true; // Suppress the error
}

// Custom exception handler
function customExceptionHandler($exception) {
    $error_message = "[" . date('Y-m-d H:i:s') . "] PHP Exception: " . $exception->getMessage() .
                    " in " . $exception->getFile() . " on line " . $exception->getLine() . "\n";
    error_log($error_message, 3, __DIR__ . '/../logs/php_errors.log');

    // Show user-friendly error page
    http_response_code(500);
    if (DEBUG_MODE) {
        echo "<h1>Errore del Sistema</h1>";
        echo "<p>Si è verificato un errore. Controlla il log per i dettagli.</p>";
        echo "<pre>" . $exception->getMessage() . "</pre>";
    } else {
        echo "<h1>Errore del Sistema</h1>";
        echo "<p>Si è verificato un errore interno. Riprova più tardi.</p>";
    }
    exit;
}

// Set custom handlers
set_error_handler("customErrorHandler");
set_exception_handler("customExceptionHandler");

// Log startup
error_log("[" . date('Y-m-d H:i:s') . "] MSP Preventivi Application Started\n", 3, $log_file);
?>