<?php


namespace Controller;
defined('ROOTPATH') or exit('Access Denied!');
use app;
use PHPMailer\PHPMailer\PHPMailer;
// authorizeUser(['admin']);
use \Core\Controller;
use \PDOException;
class Recover_pwdController
{
	use Controller;

	public function index()
	{

		$data = [
			'title' => APP_NAME . ' | Home',
		];
		// call the view() method to display the view file

		$this->view('recover_pwd', $data);
	}

	public function recover()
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
		if (empty($input['username']) && empty($input['email'])) {
			$errors[] = "Username or email is required.";
		}
		if (!empty($input['email']) && !filter_var($input['email'], FILTER_VALIDATE_EMAIL)) {
			$errors[] = "A valid email is required.";
		}
		return $errors;
	}


	private function findUser($data)
	{
		if (isset($data['email'])) {
			// Fetch student by s_id or email
			$query = "SELECT u.* 
					  FROM users u 
					  WHERE u.email = :email LIMIT 1";
			$params = ['email' => $data['email']];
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
		$activation_token_expires_at = date('Y-m-d H:i:s', strtotime('+20 minutes'));
		$token = $utils->generateJWT([
			'user_id' => $user['user_id'],
			'role' => $user['role'],
			'exp' => $activation_token_expires_at
		]);
		
		

		insertResetToken(['user_id' => $user['user_id'], 'reset_token' => $token, 'expires_at' => $activation_token_expires_at]);
		$to = $user['email'];
		$resetLink = "http://localhost/password-security-system/change_password?token=$token&uid={$user['user_id']}";
		$subject = "Password Reset Link";
		$body = "<p>Dear user,</p>
				<p>Click the link below to reset your password:</p>
				<p><a href=\"$resetLink\">$resetLink</a></p>
				<p>This link will expire in 20 minutes.</p>
				<br>
				<p>Best regards,<br>The Team</p>";
		// dd([$to, $subject, $body]);
		// .dd(send_verification_email($to, $subject, $body));
		$email_results = send_verification_email($to, $subject, $body);


		if (is_array($email_results) && $email_results['status'] === 'error') {
		
			http_response_code(429);
			return $email_results;

		} else {

			return [
				'success' => true,
				'status' => 'success',
					
				'message' => 'Reset Link sent to your Email, check to Reset Your password'
			];
		}
	}
}