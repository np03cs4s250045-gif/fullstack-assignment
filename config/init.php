<?php
/**
 * Bootstrap - suppress raw errors on server, avoid blank 500
 */
if (!defined('REAL_ESTATE_INIT')) {
    define('REAL_ESTATE_INIT', true);
    ini_set('display_errors', '0');
    ini_set('log_errors', '1');
    set_exception_handler(function (Throwable $e) {
        http_response_code(500);
        header('Content-Type: text/html; charset=utf-8');
        echo '<!DOCTYPE html><html><head><title>Error</title></head><body>';
        echo '<h1>Something went wrong</h1><p>Please try again later.</p>';
        echo '</body></html>';
        exit;
    });
}
