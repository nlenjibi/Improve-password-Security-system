<?php


namespace Controller;
defined('ROOTPATH') or exit('Access Denied!');


// authorizeUser(['admin']);
use \Core\Controller;
class SecurityController
{
	use Controller;

	public function index()
	{

		$data = [
			'title' => APP_NAME . ' | Home',
		];
		// call the view() method to display the view file

		$this->view('student/stusecurity', $data);
	}

	public function changePassword(): void
	{
		$this->jsonResponse(function () {
			if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
				http_response_code(405);
				return ['message' => 'Method Not Allowed'];
			}

				$data = $this->getRequestData();
			// dd($data	);
			if (!is_array($data)) {
				return ['message' => 'Invalid input data.'];
			}
			
			$errors = $this->validateUserInput($data);
			if (!empty($errors)) {
				return ['message' => implode(' ', $errors)];
			}
			$userId = $_SESSION['USER']['user_id'] ?? null;
			if (!$userId) {
				http_response_code(401);
				return ['message' => 'User not authenticated.'];
			}

			$user = $this->findUser($userId);
			if (!$user) {
				http_response_code(404);
				return ['message' => 'User not found.'];
			}


			$newPassword = trim($data['new_password'] ?? '');
			$oldPassword = $data['current_password'] ?? '';

		
			if (!password_verify($oldPassword, $user['password_hash'])) {
				return ['message' => 'Current password is incorrect.'];
			}

			// Prevent reusing the same password
			if (password_verify($newPassword, $user['password_hash'])) {
				return ['message' => 'New password cannot be the same as the current password.'];
			}

			
			$updateData = [
				'user_id' => $userId,
				'password' => $newPassword
			];
			//dd($updateData);

			if (UpdatePassword($updateData)) {
			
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
	private function validateUserInput($input): array
	{
		$errors = [];


		if (empty($input['new_password']) || empty($input['confirm_password'] || empty($input['current_password']))) {
			$errors[] = "Password is required.";
		}

		if (strlen($input['new_password']) < 8)
			$errors[] = 'At least 8 characters.';
		if (!preg_match('/[A-Z]/', $input['new_password']))
			$errors[] = 'Include an uppercase letter.';
		if (!preg_match('/[a-z]/', $input['new_password']))
			$errors[] = 'Include a lowercase letter.';
		if (!preg_match('/[0-9]/', $input['new_password']))
			$errors[] = 'Include a digit.';
		if (!preg_match('/[^A-Za-z0-9]/', $input['new_password']))
			$errors[] = 'Include a symbol.';
		if (preg_match('/(.)\1{3,}/', $input['new_password']))
			$errors[] = 'Avoid repeated characters.';
		if ($input['new_password'] !== $input['confirm_password']) {
			$errors[] = "Passwords do not match.";
		}
		return $errors;
	}
	/**
	 * Helper function to send a JSON response with security headers and CSRF token verification.
	 *
	 * @param callable $callback The function to execute for generating the response.
	 */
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

	private function log($activityType, $description)
	{
		if (!empty($_SESSION['USER'])) {
			$userId = $_SESSION['USER']['id'] ?? null;
			$username = $_SESSION['USER']['username'] ?? null;

		}
		logUserActivity($userId, $activityType, $description);
	}

}

