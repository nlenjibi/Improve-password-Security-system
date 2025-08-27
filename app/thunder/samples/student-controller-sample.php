<?php

namespace Controller;
defined('ROOTPATH') OR exit('Access Denied!');
authorizeUser('student');	
use \Core\Controller;
class {CLASSNAME}Controller
{
	use Controller;

	public function index()
	{
		
		$data = [
			'title' => APP_NAME.' | Home',
		];
		// call the view() method to display the view file
		
		$this->view('student/{classname}', $data);
    }
	public function list(): void
	{
		$this->jsonResponse(function () {
			if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
				http_response_code(405);
				return ['message' => 'Method Not Allowed'];
			}
			$students = getAllStudents();
			if ($students !== false) {
				$this->log('update', "Staff with this id: {$userId} updated profile picture");

				return ['success' => true, 'message' => 'student data fetch successfully', 'data' => $students];
			}
			return ['message' => 'Failed to fetch students data.'];
		});
	}
	public function fetchStudent(): void
	{
		$this->jsonResponse(function () {
			if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
				http_response_code(405);
				return ['message' => 'Method Not Allowed'];
			}
			$id = URL(2);
			if (empty($id) || !is_numeric($id)) {
				http_response_code(400);
				return ['message' => 'Invalid student ID.'];
			}
			$student = getStudentById($id);
			if ($student !== false) {
				return [
					'success' => true,
					'message' => 'student data fetch successfully',
					'data' => $student
				];
			}
			http_response_code(404);
			return ['message' => 'Student not found.'];
		});
	}
	public function fetchAllStudent(): void
	{
		$this->jsonResponse(function () {
			if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
				http_response_code(405);
				return ['message' => 'Method Not Allowed'];
			}
			$id = URL(2);
			if (empty($id) || !is_numeric($id)) {
				http_response_code(400);
				return ['message' => 'Invalid student ID.'];
			}
			$student = getAllStudentById($id);
			if ($student !== false) {
				return [
					'success' => true,
					'message' => 'student data fetch successfully',
					'data' => $student
				];
			}
			http_response_code(404);
			return ['message' => 'Student not found.'];
		});
	}

	/**
	 * Add a new student.
	 */
	public function add(): void
	{
		$this->jsonResponse(function () {
			if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
				http_response_code(405);
				return ['message' => 'Method Not Allowed'];
			}
			$data = (isset($_SERVER["CONTENT_TYPE"]) && strpos($_SERVER["CONTENT_TYPE"], "multipart/form-data") !== false)
				? $_POST
				: json_decode(file_get_contents('php://input'), true);

			$errors = $this->validate_user_input($data);
			if (!empty($errors)) {
				return ['message' => implode(' ', $errors)];
			}

			$username = strtolower(str_replace(' ', '', $data['full_name']));
			$email = $username . '@cktutas.edu.gh';
			$password = password_hash('12345678', PASSWORD_DEFAULT);

			if (query("SELECT id FROM users WHERE email = :email LIMIT 1", ['email' => $email])) {
				return ['message' => "Email already exists"];
			}

			$userData = [
				'username' => $username,
				'password' => $password,
				'email' => $email,
				'role' => 'student',
			];

			$lastId = insertUser($userData);
			if ($lastId) {
				$studentData = [
					'user_id' => $lastId,
					'student_id' => generateStudentId(),
					'full_name' => $data['full_name'],
					'dob' => $data['dob'],
					'gender' => $data['gender'],
					'program_of_study' => $data['program_of_study'],
					'department' => $data['department'],
					'address' => $data['address'] ?? null,
					'phone' => $data['phone'] ?? null,
				];
				if (insertStudent($studentData)) {
					return ['success' => true, 'message' => "Student created successfully."];
				}
				return ['message' => "Unable to create student."];
			}
			return ['message' => "Unable to create user."];
		});
	}

	/**
	 * Update a student.
	 */
	public function update(): void
	{
		$this->jsonResponse(function () {
			if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
				http_response_code(405);
				return ['message' => 'Method Not Allowed'];
			}
			$data = json_decode(file_get_contents('php://input'), true);
			if (!is_array($data)) {
				return ['message' => 'Invalid input data.'];
			}
			$errors = $this->validate_user_input($data);
			if (!empty($errors)) {
				return ['message' => implode(' ', $errors)];
			}
			if (empty($data['id']) || !is_numeric($data['id'])) {
				http_response_code(400);
				return ['message' => 'Invalid student ID.'];
			}
			$studentId = $data['id'];
			$student = getStudentById($studentId)[0] ?? null;
			if (!$student) {
				http_response_code(404);
				return ['message' => 'Student not found.'];
			}
			$userId = $student['user_id'];
			$username = strtolower(str_replace(' ', '', $data['full_name']));
			$email = $username . '@cktutas.edu.gh';

			if (query("SELECT id FROM users WHERE email = :email AND id != :id LIMIT 1", ['email' => $email, 'id' => $userId])) {
				return ['message' => "Email already exists"];
			}

			$userData = [
				'username' => $username,
				'email' => $email,
			];
			$studentData = [
				'full_name' => $data['full_name'],
				'dob' => $data['dob'],
				'gender' => $data['gender'],
				'program_of_study' => $data['program_of_study'],
				'department' => $data['department'],
				'address' => $data['address'] ?? null,
				'phone' => $data['phone'] ?? null,
			];
			$userUpdated = updateUser($userId, $userData);
			$studentUpdated = updateStudent($studentId, $studentData, $student);

			if ($userUpdated || $studentUpdated) {
				return ['success' => true, 'message' => "Student updated successfully."];
			}
			return ['message' => "Unable to update student."];
		});
	}

	/**
	 * Soft delete a student.
	 */
	public function delete(): void
	{
		$this->jsonResponse(function () {
			if ($_SERVER['REQUEST_METHOD'] !== 'PATCH') {
				http_response_code(405);
				return ['message' => 'Method Not Allowed'];
			}
			$data = json_decode(file_get_contents('php://input'), true);
			if (!is_array($data)) {
				return ['message' => 'Invalid input data.'];
			}
			if (empty($data['id']) || !is_numeric($data['id'])) {
				http_response_code(400);
				return ['message' => 'Invalid student ID.'];
			}
			$studentId = $data['id'];
			$student = getStudentById($studentId)[0] ?? null;
			if (!$student) {
				http_response_code(404);
				return ['message' => 'Student not found.'];
			}
			$userId = $student['user_id'];
			$softDelete = softDeleteStudent($studentId);
			$deactivateUser = deactivateUser($userId);
			if ($softDelete && $deactivateUser) {
				return ['success' => true, 'message' => "Student deleted successfully."];
			}
			return ['message' => "Unable to delete student."];
		});
	}

	/**
	 * Validate user input for student creation/update.
	 */
	private function validate_user_input($input): array
	{
		$errors = [];
		if (empty($input['full_name']) || !preg_match("/^[a-zA-Z\s]+$/", $input['full_name'])) {
			$errors[] = "A valid full name is required.";
		}
		if (empty($input['dob']) || !preg_match("/^\d{4}-\d{2}-\d{2}$/", $input['dob'])) {
			$errors[] = "A valid date of birth is required (YYYY-MM-DD).";
		}
		if (empty($input['gender']) || !in_array(strtolower($input['gender']), ['male', 'female'])) {
			$errors[] = "Gender must be 'male' or 'female'.";
		}
		if (empty($input['program_of_study'])) {
			$errors[] = "Program of study is required.";
		}
		if (empty($input['department'])) {
			$errors[] = "Department is required.";
		}
		if (!empty($input['phone']) && !preg_match("/^[0-9\-\+\s\(\)]+$/", $input['phone'])) {
			$errors[] = "A valid phone number is required.";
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
	
	private function log($activityType,  $description)
	{
		if (!empty($_SESSION['USER'])) {
			$userId = $_SESSION['USER']['id'] ?? null;
			$username = $_SESSION['USER']['username'] ?? null;
			
		}
		logUserActivity($userId, $activityType, $description);
	}
}
	


