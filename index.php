<?php

session_start();
define('ROOTPATH', __DIR__ . DIRECTORY_SEPARATOR);
$minPHPVersion = '8.0';
if (phpversion() < $minPHPVersion) {
    die("Your PHP version must be {$minPHPVersion} or higher to run this app. Your current version is " . phpversion());
}


foreach (glob(ROOTPATH . "app/core/*.php") as $filename)   
        require $filename;
foreach (glob(ROOTPATH . "app/models/*.php") as $filename)   
        require $filename;
 require ROOTPATH . "app/middleware/auth.php";  
 require ROOTPATH . "app/middleware/mailler.php";  
// spl_autoload_register(function($classname){

// 	$classname = explode("\\", $classname);
// 	$classname = end($classname);
// 	require $filename = "app/models/".ucfirst($classname).".php";
// });
/** Load Initialization Files **/


// Ensure Composer Autoload is Available
if (!file_exists(ROOTPATH . 'vendor/autoload.php')) {
    die("Autoloader not found. Please run 'composer install'.");
}
require_once ROOTPATH . "vendor/autoload.php";


//** Bootstrap Application **/
$app = new App();
