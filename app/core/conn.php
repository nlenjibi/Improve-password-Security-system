<?php 

defined('ROOTPATH') OR exit('Access Denied!');

// Determine if running on localhost
$isLocalhost = (empty($_SERVER['SERVER_NAME']) && php_sapi_name() === 'cli') 
               || (!empty($_SERVER['SERVER_NAME']) && $_SERVER['SERVER_NAME'] === 'localhost');


/** Root Path */
if ($isLocalhost) {
    define('ROOT', 'http://localhost/password-security-system');
} else {
    // Dynamic detection for production
    define('ROOT', 'http://localhost/password-security-system');
}

/** Application Metadata */
define('APP_NAME', "SRMS");
define('APP_DESC', "Best website on the planet");
define('APP_KEYWORDS', "PHP, MVC, Framework, MySQL, PDO, Bootstrap");
define('APP_AUTHOR', "Nlenjibi Timothy");
define('APP_VERSION', "1.0.0");
define('COPYRIGHT', "&copy; " . date('Y') . " " . APP_NAME);
define('COMPANY', "ModernTech");
/** Error Reporting */
if ($isLocalhost || (getenv('DEBUG') === 'true')) {
    ini_set('display_errors', 1);
    ini_set('display_startup_errors', 1);
    error_reporting(E_ALL);
    define('DEBUG', true);
} else {
    ini_set('display_errors', 0);
    ini_set('log_errors', 1);
    ini_set('error_log', __DIR__ . '../logs/error.log');
    define('DEBUG', false);
}


