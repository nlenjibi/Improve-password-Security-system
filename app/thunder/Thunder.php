<?php

namespace Thunder;

defined('CPATH') OR exit('Access Denied!');

if (!defined('DS')) {
    define('DS', DIRECTORY_SEPARATOR);
}

/**
 * Thunder class
 */

class Thunder
{
    private $version = '1.0.0';

    /**
     * Perform database operations
     * @param array $argv
     */

    /**
     * Lists available resources based on the specified mode.
     *
     * @param array $argv Command line arguments.
     */
    public function list($argv)
    {
        $mode = $argv[1] ?? null;

        switch ($mode) {
           
            case 'list:controllers':
                $this->listControllers();
                break;
            case 'list:models':
                $this->listModels();
                break;
            case 'list:views':
                $this->listViews();
                break;
            case 'list:adminviews':
                $this->listAdminViews();
                break;
            
            default:
                die("\n\rUnknown command $argv[1]");
        }
    }

    private function listControllers()
    {
        $folder = 'app' . DS . 'controllers' . DS;

        if (!file_exists($folder)) {
            die("\n\rNo controller files were found\n\r");
        }

        $files = glob($folder . "*.php");
        echo "\n\rController files:\n\r";

        foreach ($files as $file) {
            echo basename($file) . "\n\r";
        }
    }

    private function listModels()
    {
        $folder = 'app' . DS . 'models' . DS;

        if (!file_exists($folder)) {
            die("\n\rNo model files were found\n\r");
        }

        $files = glob($folder . "*.php");
        echo "\n\rModel files:\n\r";

        foreach ($files as $file) {
            echo basename($file) . "\n\r";
        }
    }
    


    private function listViews()
    {
        $folder = 'app' . DS . 'views' . DS;

        if (!file_exists($folder)) {
            die("\n\rNo view files were found\n\r");
        }

        $files = glob($folder . "*.php");
        echo "\n\rView files:\n\r";

        foreach ($files as $file) {
            echo basename($file) . "\n\r";
        }
    }
  
    private function listAdminViews()
    {
        $folder = 'app' . DS . 'views'.DS.'admin' . DS;

        if (!file_exists($folder)) {
            die("\n\rNo view files were found\n\r");
        }

        $files = glob($folder . "*.php");
        echo "\n\rView files:\n\r";

        foreach ($files as $file) {
            echo basename($file) . "\n\r";
        }
    }
  

    /**
     * Create a new resource.
     *
     * @param array $argv Command line arguments.
     */
    public function make($argv)
    {
        $mode = $argv[1] ?? null;
        $classname = $argv[2] ?? null;

        if (empty($classname)) {
            die("\n\rPlease provide a class name\n\r");
        }

        $classname = preg_replace("/[^a-zA-Z0-9_]+/", "", $classname);
        $classname = ucfirst($classname);

        if (preg_match("/^[0-9]+/", $classname)) {
            die("\n\rClass names can't start with a number\n\r");
        }

        switch ($mode) {
            case 'make:controller':
                $this->makeController($classname);
                break;
            case 'make:admincontroller':
                $this->makeAdminController($classname);
                break;
            case 'make:staffcontroller':
                $this->makeStaffController($classname);
                break;
            case 'make:studentcontroller':
                $this->makeStudentController($classname);
                break;
            case 'make:model':
                $this->makeModel($classname);
                break;
            
            case 'make:view':
                $this->makeView($classname);
                break;
            case 'make:adminview':
                $this->makeAdminView($classname);
                break;
            case 'make:staffview':
                $this->makeStaffView($classname);
                break;
            case 'make:studentview':
                $this->makeStudentView($classname);
                break;
            default:
                die("\n\rUnknown command $argv[1]");
        }
    }

    private function makeController($classname)
    {
        $filename = 'app' . DS . 'controllers' . DS . $classname . "Controller.php";

        if (file_exists($filename)) {
            die("\n\rThat controller already exists\n\r");
        }

        $sample_file = file_get_contents('app' . DS . 'thunder' . DS . 'samples' . DS . 'controller-sample.php');
        $sample_file = preg_replace("/\{CLASSNAME\}/", $classname, $sample_file);
        $sample_file = preg_replace("/\{classname\}/", strtolower($classname), $sample_file);

        if (file_put_contents($filename, $sample_file)) {
            die("\n\rController created successfully\n\r");
        } else {
            die("\n\rFailed to create Controller due to an error\n\r");
        }
    }
    private function makeAdminController($classname)
    {
        $filename = 'app' . DS . 'controllers'  . DS . $classname . "Controller.php";

        if (file_exists($filename)) {
            die("\n\rThat controller already exists\n\r");
        }

        $sample_file = file_get_contents('app' . DS . 'thunder' . DS . 'samples' . DS . 'admin-controller-sample.php');
        $sample_file = preg_replace("/\{CLASSNAME\}/", $classname, $sample_file);
        $sample_file = preg_replace("/\{classname\}/", strtolower($classname), $sample_file);

        if (file_put_contents($filename, $sample_file)) {
            die("\n\rController created successfully\n\r");
        } else {
            die("\n\rFailed to create Controller due to an error\n\r");
        }
    }
    private function makeStaffController($classname)
    {
        $filename = 'app' . DS . 'controllers'  . DS . $classname . "Controller.php";

        if (file_exists($filename)) {
            die("\n\rThat controller already exists\n\r");
        }

        $sample_file = file_get_contents('app' . DS . 'thunder' . DS . 'samples' . DS . 'staff-controller-sample.php');
        $sample_file = preg_replace("/\{CLASSNAME\}/", $classname, $sample_file);
        $sample_file = preg_replace("/\{classname\}/", strtolower($classname), $sample_file);

        if (file_put_contents($filename, $sample_file)) {
            die("\n\rController created successfully\n\r");
        } else {
            die("\n\rFailed to create Controller due to an error\n\r");
        }
    }
    private function makeStudentController($classname)
    {
        $filename = 'app' . DS . 'controllers'  . DS . $classname . "Controller.php";

        if (file_exists($filename)) {
            die("\n\rThat controller already exists\n\r");
        }

        $sample_file = file_get_contents('app' . DS . 'thunder' . DS . 'samples' . DS . 'student-controller-sample.php');
        $sample_file = preg_replace("/\{CLASSNAME\}/", $classname, $sample_file);
        $sample_file = preg_replace("/\{classname\}/", strtolower($classname), $sample_file);

        if (file_put_contents($filename, $sample_file)) {
            die("\n\rController created successfully\n\r");
        } else {
            die("\n\rFailed to create Controller due to an error\n\r");
        }
    }

    private function makeModel($classname)
    {
        $filename = 'app' . DS . 'models' . DS . $classname . ".php";

        if (file_exists($filename)) {
            die("\n\rThat model already exists\n\r");
        }

        $sample_file = file_get_contents('app' . DS . 'thunder' . DS . 'samples' . DS . 'model-sample.php');
        $sample_file = preg_replace("/\{CLASSNAME\}/", $classname, $sample_file);
        $sample_file = preg_replace("/\{table\}/", strtolower($classname) . 's', $sample_file);

        if (file_put_contents($filename, $sample_file)) {
            die("\n\rModel created successfully\n\r");
        } else {
            die("\n\rFailed to create Model due to an error\n\r");
        }
    }

   
    private function makeView($classname)
    {
        $filename = 'app' . DS . 'views' . DS . strtolower($classname) . ".php";

        if (file_exists($filename)) {
            die("\n\rThat view already exists\n\r");
        }

        $sample_file = file_get_contents('app' . DS . 'thunder' . DS . 'samples' . DS . 'view-sample.php');
        $sample_file = preg_replace("/\{viewname\}/", strtolower($classname), $sample_file);

        if (file_put_contents($filename, $sample_file)) {
            die("\n\rView created successfully\n\r");
        } else {
            die("\n\rFailed to create View due to an error\n\r");
        }
    }
    private function makeAdminView($classname)
    {
        $filename = 'app' . DS . 'views' . DS .'admin' . DS . strtolower($classname) . ".php";

        if (file_exists($filename)) {
            die("\n\rThat view already exists\n\r");
        }

        $sample_file = file_get_contents('app' . DS . 'thunder' . DS . 'samples' . DS . 'admin-view-sample.php');
        $sample_file = preg_replace("/\{viewname\}/", strtolower($classname), $sample_file);

        if (file_put_contents($filename, $sample_file)) {
            die("\n\rView created successfully\n\r");
        } else {
            die("\n\rFailed to create View due to an error\n\r");
        }
    }
    private function makeStaffView($classname)
    {
        $filename = 'app' . DS . 'views' . DS .'staff' . DS . strtolower($classname) . ".php";

        if (file_exists($filename)) {
            die("\n\rThat view already exists\n\r");
        }

        $sample_file = file_get_contents('app' . DS . 'thunder' . DS . 'samples' . DS . 'staff-view-sample.php');
        $sample_file = preg_replace("/\{viewname\}/", strtolower($classname), $sample_file);

        if (file_put_contents($filename, $sample_file)) {
            die("\n\rView created successfully\n\r");
        } else {
            die("\n\rFailed to create View due to an error\n\r");
        }
    }
    private function makeStudentView($classname)
    {
        $filename = 'app' . DS . 'views' . DS .'student' . DS . strtolower($classname) . ".php";

        if (file_exists($filename)) {
            die("\n\rThat view already exists\n\r");
        }

        $sample_file = file_get_contents('app' . DS . 'thunder' . DS . 'samples' . DS . 'student-view-sample.php');
        $sample_file = preg_replace("/\{viewname\}/", strtolower($classname), $sample_file);

        if (file_put_contents($filename, $sample_file)) {
            die("\n\rView created successfully\n\r");
        } else {
            die("\n\rFailed to create View due to an error\n\r");
        }
    }

    
    /**
     * Provides help on how to use the command line tool.
     */
    public function help()
    {
        echo "
    Thunder v$this->version Command Line Tool

    Usage: php thunder [command] [options]

    Commands:           
    Generators
    make:controller    Generates a new controller file.
    make:admincontroller Generates a new admin controller file.
    make:model         Generates a new model file.
    make:view          Generates a new view file.
    make:adminview     Generates a new admin view file.

    Deletion
    delete:view        Deletes a view file.
    delete:adminview   Deletes an admin view file.
    delete:controller  Deletes a controller file.
    delete:model       Deletes a model file.
    
    Other
    list:controllers   Displays all available controllers.
    list:models        Displays all available models.
    list:views         Displays all available views.
    list:adminviews    Displays all available admin views.
        ";
    }

   
    public function delete($argv)
    {
        $mode = $argv[1] ?? null;
        $filename = $argv[2] ?? null;

        if (empty($filename)) {
            die("\n\rPlease provide a resource name\n\r");
        }

        switch ($mode) {
            case 'delete:view':
                $this->deleteView($filename);
                break;
            case 'delete:adminview':
                $this->deleteAdminView($filename);
                break;
            case 'delete:controller':
                $this->deleteController($filename);
                break;
            case 'delete:model':
                $this->deleteModel($filename);
                break;
            default:
                die("\n\rUnknown command $argv[1]\n\r");
        }
    }

    /**
     * Delete a view file.
     *
     * @param string $viewName The name of the view file to delete.
     */
    private function deleteView($viewName)
    {
        $filename = 'app' . DS . 'views' . DS . strtolower($viewName) . ".php";

        if (!file_exists($filename)) {
            die("\n\rView file not found: $viewName\n\r");
        }

        if (unlink($filename)) {
            die("\n\rView deleted successfully: $viewName\n\r");
        } else {
            die("\n\rFailed to delete view: $viewName\n\r");
        }
    }
    private function deleteAdminView($viewName)
    {
        $filename = 'app' . DS . 'views' . DS .'admin' . DS . strtolower($viewName) . ".php";

        if (!file_exists($filename)) {
            die("\n\rView file not found: $viewName\n\r");
        }

        if (unlink($filename)) {
            die("\n\rView deleted successfully: $viewName\n\r");
        } else {
            die("\n\rFailed to delete view: $viewName\n\r");
        }
    }

    /**
     * Delete a controller file.
     *
     * @param string $controllerName The name of the controller file to delete.
     */
    private function deleteController($controllerName)
    {
        $filename = 'app' . DS . 'controllers' . DS . ucfirst($controllerName) . "Controller.php";

        if (!file_exists($filename)) {
            die("\n\rController file not found: $controllerName\n\r");
        }

        if (unlink($filename)) {
            die("\n\rController deleted successfully: $controllerName\n\r");
        } else {
            die("\n\rFailed to delete controller: $controllerName\n\r");
        }
    }

    /**
     * Delete a model file.
     *
     * @param string $modelName The name of the model file to delete.
     */
    private function deleteModel($modelName)
    {
        $filename = 'app' . DS . 'models' . DS . ucfirst($modelName) . ".php";

        if (!file_exists($filename)) {
            die("\n\rModel file not found: $modelName\n\r");
        }

        if (unlink($filename)) {
            die("\n\rModel deleted successfully: $modelName\n\r");
        } else {
            die("\n\rFailed to delete model: $modelName\n\r");
        }
    }
}

// Autoload classes
spl_autoload_register(function ($class) {
    $prefix = 'Thunder\\';
    $base_dir = __DIR__ . '/../';

    $len = strlen($prefix);
    if (strncmp($prefix, $class, $len) !== 0) {
        return;
    }

    $relative_class = substr($class, $len);
    $file = $base_dir . str_replace('\\', '/', $relative_class) . '.php';

    if (file_exists($file)) {
        require $file;
    }
});

// Command line interface
if (php_sapi_name() == 'cli') {
    $argv = $_SERVER['argv'];
    $command = $argv[1] ?? null;

    $thunder = new Thunder();

    switch ($command) {
      
        case 'list':
            $thunder->list($argv);
            break;
        case 'make':
            $thunder->make($argv);
            break;
       
        case 'delete':
            $thunder->delete($argv);
            
            break;
        case 'help':
            // $thunder->help();
            break;
       
    }
} else {
    die('This script can only be run from the command line.');
}