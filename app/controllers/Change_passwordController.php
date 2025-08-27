<?php


namespace Controller;
defined('ROOTPATH') or exit('Access Denied!');
use \DateTime;

use App;
use \PDOException;
// authorizeUser(['admin']);
use \Core\Controller;
class Change_passwordController
{
	use Controller;

	public function index()
	{
		require_once(ROOTPATH . 'app/middleware/utils.php');
		$utils = new App\Middleware\Utils();

		$data = [
			'title' => APP_NAME . ' | Home',
		];
		if (isset($_GET['token']) && isset($_GET['uid'])) {
			$token = $_GET['token'];
			$user_id = $_GET['uid'];
			$_SESSION['user_id'] = $user_id;
			// Get latest reset request
			$query = "SELECT reset_token, expires_at, used FROM password_resets 
								WHERE user_id = :user_id ORDER BY id DESC LIMIT 1";
			$results = query($query, ['user_id' => $user_id]);

			if (empty($results)) {
				die("No reset request found.");
			}

			if (new DateTime() > new DateTime($results[0]['expires_at'])) {
				die("This reset link has expired.");
			}
			if ($results[0]['used']) {
				die("This reset link has already been used.");
			}
			if (!$utils->validateJWT($token)) {
				die("Invalid token.");
			}

			$this->view('change_password', $data);
		}else	
			die('You are not authorized to access this page.');
	}
	public function changePassword(): void
	{
		$this->jsonResponse(function () {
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
			$bruteForceResult = preventBruteForceLogin($data);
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
			$userId = $_SESSION['user_id'] ?? null;
			if (!$userId) {
				http_response_code(401);
				return ['message' => 'User not authenticated.'];
			}

			$user = $this->findUser($userId);
			if (!$user) {
				http_response_code(404);
				return ['message' => 'User not found.'];
			}

			$newPassword = trim($data['password'] ?? '');




			$updateData = [
				'user_id' => $userId,
				'password' => $newPassword
			];

			if (UpdatePassword($updateData)) {
				
				updateResetlink(['user_id'=>$userId]);
				return ['success' => true, 'message' => "Password updated successfully."];
			}
			return ['message' => "Unable to update password."];
		});
	}
	private function findUser($user_id)
	{
		if (isset($user_id)) {
			// Fetch student by s_id or email
			$query = "SELECT u.* 
					  FROM users u 
					  WHERE u.user_id = :user_id LIMIT 1";
			$params = ['user_id' => $user_id];
		}
		$result = query($query, $params);
		return $result[0] ?? null;
	}
	private function getRequestData()
	{
		if (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "multipart/form-data") !== false) {
			return $_POST;
		}
		return json_decode(file_get_contents('php://input'), true);
	}

	/**
	 * Helper function to send a JSON response with security headers and CSRF token verification.
	 *
	 * @param callable $callback The function to execute for generating the response.
	 */
	private function validateUserInput($input): array
	{
		$errors = [];


		if (empty($input['password']) || empty($input['confirm_password'])) {
			$errors[] = "Password is required.";
		}
		
		if (strlen($input['password']) < 8)
			$errors[] = 'At least 8 characters.';
		if (!preg_match('/[A-Z]/', $input['password']))
			$errors[] = 'Include an uppercase letter.';
		if (!preg_match('/[a-z]/', $input['password']))
			$errors[] = 'Include a lowercase letter.';
		if (!preg_match('/[0-9]/', $input['password']))
			$errors[] = 'Include a digit.';
		if (!preg_match('/[^A-Za-z0-9]/', $input['password']))
			$errors[] = 'Include a symbol.';
		if (preg_match('/(.)\1{3,}/', $input['password']))
			$errors[] = 'Avoid repeated characters.';
		if ($input['password'] !== $input['confirm_password']) {
			$errors[] = "Passwords do not match.";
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
}

