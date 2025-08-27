<?php 

namespace Core;

defined('ROOTPATH') OR exit('Access Denied!');
use Exception;

trait Controller
{
    /**
     * Controller constructor.
     * Initialize the controller if needed.
     */
    public function __construct()
    {
        // Optional: Load configuration files or initialization tasks if necessary.
    }

    /**
     * Loads and displays a view file.
     *
     * @param string $name The name of the view file (without the .view.php extension).
     * @param array $data Optional associative array of data for the view.
     */
    public function view($name, $data = [])
    {
        if (!empty($data)) {
            extract($data); // Extract variables for the view
        }

        $filename = "app/views/" . $name . ".php";

        if (file_exists($filename)) {
            require $filename;
        } else {
            $this->load404();
        }
    }

    /**
     * Redirects to a different URL.
     *
     * @param string $url The URL to redirect to.
     * @param int $statusCode The HTTP status code for the redirection.
     */
    public function redirect(string $url, int $statusCode = 302)
    {
        header('Location: ' . $url, true, $statusCode);
        exit();
    }

    /**
     * Loads a model class.
     *
     * @param string $name The name of the model class.
     * @return object|bool The instantiated model object or false if not found.
     */
    public function loadModel($name): bool|object
    {
        $modelClass = "\\Model\\" . ucfirst($name);

        if (class_exists($modelClass)) {
            return new $modelClass();
        }

        return false;
    }

    /**
     * Loads the 404 error view.
     */
    private function load404(): void
    {
        $filename = "app/views/404.php";

        if (file_exists($filename)) {
            require $filename;
        } else {
            echo "404 - View not found.";
        }
    }

    /**
     * Renders a view with optional arguments.
     *
     * @param string $view The name of the view file.
     * @param array $args Associative array of arguments for the view.
     */
    public function render(string $view, array $args = []): void
    {
        $file = "app/views/{$view}.php";

        if (is_readable($file)) {
            extract($args, EXTR_SKIP);
            require $file;
        } else {
            $this->load404();
        }
    }

    /**
     * Check if a view file exists.
     *
     * @param string $view The name of the view file.
     * @return bool True if the file exists, false otherwise.
     */
    public function viewExists(string $view): bool
    {
        $file = "app/views/{$view}.php";
        return is_readable($file);
    }

    /**
     * Get the contents of a view file.
     *
     * @param string $view The name of the view file.
     * @return string The file contents.
     * @throws Exception If the view file does not exist.
     */
    public function getViewContents(string $view): string
    {
        $file = "app/views/{$view}.php";

        if (is_readable($file)) {
            return file_get_contents($file);
        } else {
            throw new Exception("View file not found: {$view}");
        }
    }
}
