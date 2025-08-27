<?php
namespace Controller;

use App;
use \PDOException;
defined('ROOTPATH') or exit('Access Denied!');
use \Core\Controller;

class HomeController
{
	use Controller;

	public function index()
	{
		$data = [
			'title' => APP_NAME . ' | Home',
		];
		$this->view('home', $data);
	}

	public function login()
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

			try {
				$user = $this->findUser($data);
				//dd($user);
				if (!$user) {
					http_response_code(401);
					return ['status' => 'error', 'message' => 'Invalid credentials'];
				}

				// if (empty($user["status"])) {
				// 	http_response_code(403);
				// 	return ['status' => 'error', 'message' => 'Please verify email account before login.'];
				// }
				// dd($user['password']);
				if (!password_verify($data['password'], $user['password_hash'])) {
					http_response_code(401);
					return ['status' => 'error', 'message' => 'Invalid credentials'];
				}
				$this->markLastLoginAttemptSuccess($data['s_id']);
				return $this->doLogin($user, $utils);
			} catch (PDOException $e) {
				http_response_code(500);
				return ['status' => 'error', 'message' => 'Database error: ' . $e->getMessage()];
			}
		});
	}
	private function markLastLoginAttemptSuccess($studentId)
	{
		$query = "UPDATE login_attempts SET success=1 WHERE student_id=:student_id ORDER BY attempt_id DESC LIMIT 1";
		query($query, ['student_id' => $studentId]);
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

		if (empty($input['password'])) {
			$errors[] = "Password is required.";
		}
		return $errors;
	}


	private function findUser($data)
	{
		if (isset($data['s_id'])) {
			// Fetch student by s_id or email
			$query = "SELECT u.*, u.student_id AS s_id 
					  FROM users u 
					  WHERE u.student_id = :s_id OR u.email = :s_id LIMIT 1";
			$params = ['s_id' => $data['s_id']];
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

	private function doLogin($user, $utils = null)
	{
		$token = $utils->generateJWT([
			'user_id' => $user['user_id'],
			'role' => $user['role'],
			'exp' => time() + (12 * 60 * 60)
		]);
		$user['token'] = $token;
		$user['pending_login_user'] = true;
		$csrf_token = $utils->generateCSRFToken();
		$user['csrf_token'] = $csrf_token;
		authenticate($user);
		updateLastLogin($user['user_id']);
		// $this->logLogin($user['user_id'], $user['username'] ?? null);
		$otp = generateMfaCodeHex();
		$activation_token = password_hash($otp, PASSWORD_DEFAULT);
		$activation_token_expires_at = date('Y-m-d H:i:s', strtotime('+20 minutes'));

		updateMFACode(['user_id' => $user['user_id'], 'mfa_code' => $activation_token, 'expires_at' => $activation_token_expires_at]);
		$to = $user['email'];
		//dd($to);
		$subject = "Your Login Verification code";
		$body = "<p>Dear user, </p> <h3>Your verify OTP code is $otp <br></h3>
 					<br>
					<p>Please use this code to complete your login.</p>
					<p>This link will expire in 20 minutes.</p>
					<br>
				<	p>Best regards,<br>The Team</p>";
		// dd([$to, $subject, $body]);
		// .dd(send_verification_email($to, $subject, $body));
		$email_results = send_verification_email($to, $subject, $body);


		if (is_array($email_results) && $email_results['status'] === 'error') {
			unset($_SESSION['USER']);
			http_response_code(429);
			return $email_results;

		} else {

			return [
				'success' => true,
				'status' => 'success',
				'token' => $token,
				'role' => $user['role'],
				'user_id' => $user['user_id'],
				'username' => $user['student_id'] ?? null,
				'csrf_token' => $csrf_token,
				'message' => 'Verification Code sent to your Email'
			];
		}
	}
}