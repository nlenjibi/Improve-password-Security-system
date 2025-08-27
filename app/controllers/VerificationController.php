<?php


namespace Controller;
defined('ROOTPATH') or exit('Access Denied!');

use App;
use \PDOException;
// authorizeUser(['admin']);
use \Core\Controller;
class VerificationController
{
	use Controller;

	public function index()
	{

		$data = [
			'title' => APP_NAME . ' | Home',
		];
		// call the view() method to display the view file

		$this->view('verification', $data);
	}


	public function verify()
	{
		require_once(ROOTPATH . 'app/middleware/utils.php');
		$this->jsonResponse(function () {
			$utils = new App\Middleware\Utils();

			if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
				http_response_code(405);
				return ['message' => 'Method Not Allowed'];
			}

			$data = $this->getRequestData();
			// dd($data	);
			if (!is_array($data)) {
				return ['message' => 'Invalid input data.'];
			}
			// Check brute force before validating credentials
			$bruteForceResult = preventBruteForceVerify($data);
			//dd($bruteForceResult);
			if (is_array($bruteForceResult) && $bruteForceResult['status'] === 'error') {
				http_response_code(429);
				// $this->insertBruteForceAttempt($bruteForceResult);
				return $bruteForceResult;
			}


			$errors = $this->validateUserInput($data);
			if (!empty($errors)) {
				return ['message' => implode(' ', $errors)];
			}

			try {
				$user = $this->findUser($data);
				//dd($user);
				if (!$user) {
					http_response_code(401);
					return ['status' => 'error', 'message' => 'Invalid credentials'];
				}

				if (strtotime($user['mfa_secret_expires']) < time()) {
					http_response_code(403);
					return ['status' => 'error', 'message' => 'Verification code has expired.'];
				}
				if (!password_verify($data['otp_code'], $user['mfa_secret'])) {
					http_response_code(401);
					return ['status' => 'error', 'message' => 'Invalid credentials'];
				}

				return $this->doLogin($user, $utils);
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


		if (empty($input['otp_code'])) {
			$errors[] = "please enter a code";
		}
		return $errors;
	}



	private function findUser($data)
	{
		if (isset($_SESSION['USER']['student_id'])) {
			// Fetch student by s_id or email
			$query = "SELECT u.*, u.student_id AS s_id 
					  FROM users u 
					  WHERE u.student_id = :s_id OR u.email = :s_id LIMIT 1";
			$params = ['s_id' => $_SESSION['USER']['student_id']];
		}
		$result = query($query, $params);
		return $result[0] ?? null;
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
		if (!$token || !verifyUserCSRFToken($token)) {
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

	private function doLogin($user, $utils = null)
	{

		unset($_SESSION['USER']['pending_login_user']);

		return [
			'success' => true,
			'status' => 'success',

			'role' => $user['role'],
			'user_id' => $user['user_id'],
			'username' => $user['student_id'] ?? null,
			'message' => 'Account Verification successfull'
		];

	}


}