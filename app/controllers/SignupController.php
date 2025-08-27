<?php


namespace Controller;
defined('ROOTPATH') or exit('Access Denied!');

use App;
// authorizeUser(['admin']);
use \Core\Controller;
use \PDOException;
use PHPMailer\PHPMailer\PHPMailer;
class SignupController
{
	use Controller;

	public function index()
	{

		$data = [
			'title' => APP_NAME . ' | Home',
		];
		// call the view() method to display the view file

		$this->view('signup', $data);
	}

	public function register()
	{
		require_once(ROOTPATH . 'app/middleware/utils.php');
		$this->jsonResponse(function () {
			$utils = new App\Middleware\Utils();

			if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
				http_response_code(405);
				return ['message' => 'Method Not Allowed'];
			}

			$data = $this->getRequestData();
			if (!is_array($data)) {
				return ['message' => 'Invalid input data.'];
			}
			// // Check brute force before validating credentials
			// $bruteForceResult = preventBruteForceLogin($data);
			// if (is_array($bruteForceResult) && $bruteForceResult['status'] === 'error') {
			// 	http_response_code(429);
			// 	return $bruteForceResult;
			// }

			$errors = $this->validateUserInput($data);
			if (!empty($errors)) {
				return ['message' => implode(' ', $errors)];
			}

			try {

				$email = esc($data['email']);
				$data['password']='12345678';
				$password = password_hash($data['password'], PASSWORD_ARGON2ID);
				
				// Check if email already exists
				if (query("SELECT user_id FROM users WHERE email = :email LIMIT 1", ['email' => $email])) {
					return ['message' => "Email already exists"];
				}
				if (query("SELECT user_id FROM users WHERE student_id =:student_id LIMIT 1", ['student_id'=>$data['s_id']])) {
					return ['message' => "Student ID already exists"];
				}

				// Save user and OTP in database
				$userData = [
					'email' => $email,
					'password_hash' => $password,
					'student_id' => $data['s_id'],
					// 'activation_token_expires_at' => $activation_token_expires_at,
					
				];

				$query = "INSERT INTO users (email, password_hash, student_id) 
					VALUES (:email, :password_hash, :student_id)";
				query($query, $userData);

				return [
					'success' => true,
					'message' => 'Registration successful.'
				];



			} catch (PDOException $e) {
				http_response_code(500);
				return ['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()];
			}
		});
	}

	private function getRequestData()
	{
		if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "multipart/form-data") !== false) {
			return $_POST;
		}
		return json_decode(file_get_contents('php://input'), true);
	}

		private function validateUserInput($input): array
	{
		$errors = [];
		if (empty($input['s_id'])) {
			$errors[] = "Student ID or email is required.";
		}

		if (empty($input['username']) && empty($input['email'])) {
			$errors[] = "Username or email is required.";
		}
		if (!empty($input['email']) && !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
			$errors[] = "A valid email is required.";
		}
		return $errors;
	}


	
	private function jsonResponse(callable $callback): void
	{
	setSecurityHeaders();
		$headers = [];
		if (function_exists('getallheaders')) {
			$headers = getallheaders();
		} else {
			// Fallback for non-Apache environments
			foreach ($_SERVER as $name => $value) {
				if (substr($name, 0, 5) == 'HTTP_') {
					$header = str_replace(' ', '-', ucwords(strtolower(str_replace('_', ' ', substr($name, 5)))));
					$headers[$header] = $value;
				}
			}
		}

		// dd($headers);
		$token = $headers['X-CSRF-TOKEN'] ?? null;
		//dd($token);
		if (!$token || !verifyCSRFToken($token)) {
			http_response_code(403);
			echo json_encode(['message' => 'Invalid or missing CSRF token.', 'success' => false]);
			exit;
		}
		$response = ['message' => '', 'success' => false];
		$result = $callback();
		if (is_array($result)) {
			$response = array_merge($response, $result);
		}
		echo json_encode($response);
		exit;
	}

	private function logLogin($userId, $username = null)
	{
		$description = $username ? "User '{$username}' logged in" : "User logged in";
		logUserActivity($userId, 'login', $description);
	}

	
}