<?php 


namespace Controller;
defined('ROOTPATH') OR exit('Access Denied!');

authorizeUser('student');

// authorizeUser(['admin']);
use \Core\Controller;
class MisController
{
	use Controller;

	public function index()
	{
		
		$data = [
			'title' => APP_NAME.' | Home',
		];
		// call the view() method to display the view file
		
		$this->view('student/dashboard', $data);
    }
	public function security()
	{

		$data = [
			'title' => APP_NAME . ' | User Profile',
		];
		// call the view() method to display the view file

		$this->view('student/stusecurity', $data);
	}
	public function fetch(): void
	{
		$this->jsonResponse(function () {
			if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
				http_response_code(405);
				return ['message' => 'Method Not Allowed'];
			}
			$id = URL(2);
			//dd($id);
			$User = getUserDataById($id);
			//dd($User);
			if ($User !== false) {
				return ['success' => true, 'message' => 'user data fetch successfully', 'data' => $User];
			}
			return ['message' => 'Failed to fetch user data.'];
		});
	}
	


	public function changePassword(): void
	{
		$this->jsonResponse(function () {
			if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
				http_response_code(405);
				return ['message' => 'Method Not Allowed'];
			}

			$data = (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "multipart/form-data") !== false)
				? $_POST
				: json_decode(file_get_contents('php://input'), true);

			if (!is_array($data)) {
				return ['message' => 'Invalid input data.'];
			}

			$userId = $data['id'] ?? ($_SESSION['USER']['id'] ?? null);
			if (!$userId) {
				http_response_code(401);
				return ['message' => 'User not authenticated.'];
			}

			$user = getUserById($userId);
			if (!$user) {
				http_response_code(404);
				return ['message' => 'User not found.'];
			}

			$newPassword = trim($data['new_password'] ?? '');
			$oldPassword = $data['current_password'] ?? '';

			if ($newPassword === '') {
				return ['message' => 'Password cannot be empty.'];
			}

			if (!password_verify($oldPassword, $user['password'])) {
				return ['message' => 'Current password is incorrect.'];
			}

			// Prevent reusing the same password
			if (password_verify($newPassword, $user['password'])) {
				return ['message' => 'New password cannot be the same as the current password.'];
			}

			if (checkPasswordHistory($userId, $newPassword)) {
				return ['message' => 'You have already used this password before. Please choose a different password.'];
			}

			$updateData = [
				'id' => $userId,
				'password' => $newPassword
			];

			if (UpdatePassword($updateData)) {
				$passwordHash = password_hash($newPassword, PASSWORD_DEFAULT);
				addPasswordHistory($userId, $passwordHash);
				$this->log('security', "Staff with this id: {$userId} updated their password");
				return ['success' => true, 'message' => "Password updated successfully."];
			}
			return ['message' => "Unable to update password."];
		});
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
	



