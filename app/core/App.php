<?php

defined('ROOTPATH') OR exit('Access Denied!');

use Core\Logger;

class App
{
    private $logger;
    private $controller = 'Home'; // Default controller
    private $method = 'index';    // Default method

    public function __construct()
    {
       

        $URL = $this->splitURL();
        $this->loadController($URL);
    }

    private function splitURL()
    {
        $url = $_GET['url'] ?? 'home';
        $url = trim($url, "/");
        return $url ? explode("/", filter_var($url, FILTER_SANITIZE_URL)) : [];
    }

    private function loadController($URL)
    {
        $controllerName = ucfirst($URL[0] ?? $this->controller);
        $filename = ROOTPATH . "app/controllers/{$controllerName}Controller.php";
        //dd($filename);
        if (file_exists($filename)) {
            require_once $filename;
            $this->controller = $controllerName;
            unset($URL[0]);
        } else {
           
            require_once ROOTPATH . "app/views/404.php";
            exit;
        }
        $controllerClass = "\\Controller\\{$this->controller}Controller";
        if (!class_exists($controllerClass, false)) {
            require_once ROOTPATH . "app/views/404.php";
            exit;
        }

        $controller = new $controllerClass();
      //  dd($controller);
        $this->loadMethod($controller, $URL);
    }

    private function loadMethod($controller, $URL)
    {
        $method = $URL[1] ?? $this->method;

        if (method_exists($controller, $method)) {
            $this->method = $method;
            unset($URL[1]);
        } else {
            $this->logger->log("Method '{$method}' not found in controller '{$this->controller}'.");
            require_once ROOTPATH . "app/views/404.php";
            exit;
        }

        // Re-index parameters
        $params = array_values($URL);
        call_user_func_array([$controller, $this->method], $params);
    }
}