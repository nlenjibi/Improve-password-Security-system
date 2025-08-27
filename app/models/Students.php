<?php
defined('ROOTPATH') or exit('Access Denied!');
use PhpOffice\PhpSpreadsheet\IOFactory;
function generateStudentId()
{
    return date('Y') . str_pad(rand(1, 9999), 6, '0', STR_PAD_LEFT);
}


function insertStudent($studentData)
{
    $query = "INSERT INTO students (
            user_id,
            student_id, 
            full_name, 
            dob, 
            gender, 
            program_of_study, 
            department, 
            address, 
            phone
        ) VALUES (
            :user_id,
            :student_id, 
            :full_name, 
            :dob, 
            :gender, 
            :program_of_study, 
            :department, 
            :address, 
            :phone
        )";
    return query($query, $studentData);
}
function getAllStudents()
{
    $sql = "SELECT * FROM students WHERE deleted=0";
    return query($sql);
}
function getStudentById($id)
{
    $sql = "SELECT * FROM students WHERE id = :id";
    return query($sql, ['id' => $id]);
}
function getAllStudentById($id)
{

    $sql = "SELECT students.*, users.* 
            FROM students 
            JOIN users ON students.user_id = users.id 
            WHERE students.id = :id";
    return query($sql, ['id' => $id]);

}

function updateStudent($studentId, $studentData, $student = null)
{
    // If $student is not provided, fetch the current student data
    if ($student === null) {
        $student = getStudentById($studentId)[0];
        if (!$student) {
            return false; // Student not found
        }
    }
    // Compare current data with previous, only update changed fields
    $fields = [];
    $params = ['id' => $studentId];

    // Flatten previous student data (assuming $student[0] is the current DB row)
    $prev = $student;

    if (isset($studentData['full_name']) && $studentData['full_name'] !== $prev['full_name']) {
        $fields[] = 'full_name = :full_name';
        $params['full_name'] = $studentData['full_name'];
    }
    if (isset($studentData['dob']) && $studentData['dob'] !== $prev['dob']) {
        $fields[] = 'dob = :dob';
        $params['dob'] = $studentData['dob'];
    }
    if (isset($studentData['gender']) && $studentData['gender'] !== $prev['gender']) {
        $fields[] = 'gender = :gender';
        $params['gender'] = $studentData['gender'];
    }
    if (isset($studentData['program_of_study']) && $studentData['program_of_study'] !== $prev['program_of_study']) {
        $fields[] = 'program_of_study = :program_of_study';
        $params['program_of_study'] = $studentData['program_of_study'];
    }
    if (isset($studentData['department']) && $studentData['department'] !== $prev['department']) {
        $fields[] = 'department = :department';
        $params['department'] = $studentData['department'];
    }
    if (array_key_exists('address', $studentData) && $studentData['address'] !== $prev['address']) {
        $fields[] = 'address = :address';
        $params['address'] = $studentData['address'];
    }
    if (array_key_exists('phone', $studentData) && $studentData['phone'] !== $prev['phone']) {
        $fields[] = 'phone = :phone';
        $params['phone'] = $studentData['phone'];
    }

    if (empty($fields)) {
        // No changes to update
        return false;
    }
    $sql = "UPDATE students SET " . implode(', ', $fields) . " WHERE id = :id";

    return query($sql, $params);
}
function softDeleteStudent($studentId)
{
    $query = "UPDATE students SET deleted = 1 WHERE id = :id";
    $params = ['id' => $studentId];
    // dd($params);
    return query($query, $params);
}
function processStudentExcelUpload($file)
{
    try {
        // Validate file upload
        if (!isset($file['tmp_name']) || !is_uploaded_file($file['tmp_name'])) {
            return [
                'success' => false,
                'message' => 'No file uploaded or invalid file.',
                'count' => 0
            ];
        }

        $fileTmpPath = $file['tmp_name'];
       // dd($fileTmpPath);

        $spreadsheet = IOFactory::load($fileTmpPath);
        $worksheet = $spreadsheet->getActiveSheet();
        $rows = $worksheet->toArray();

        // Assumes header row: [full_name, dob, gender, department, address, phone]
        $header = array_map('strtolower', $rows[0]);
        unset($rows[0]);

        $count = 0;
        $inserted = 0;
        foreach ($rows as $row) {
            // Skip empty rows
          
            if (count(array_filter($row, fn($v) => trim((string)$v) !== '')) === 0) {
                continue;
            }
            // dd($row);
            // Map Excel columns to expected DB fields
            $data = [];
            foreach ($header as $i => $col) {
                $key = str_replace([' ', '_'], '', strtolower($col));
                $value = $row[$i] ?? null;
                switch ($key) {
                    case 'fullname':
                        $data['full_name'] = $value;
                        break;
                    case 'dob':
                        $data['dob'] = $value;
                        break;
                    case 'gender':
                        $data['gender'] = $value;
                        break;
                    case 'department':
                        $data['department'] = $value;
                        break;
                    case 'programofstudy':
                        $data['program_of_study'] = $value;
                        break;
                    case 'address':
                        $data['address'] = $value;
                        break;
                    case 'phone':
                        $data['phone'] = $value;
                        break;
                }
            }

            // Basic validation: skip if full_name is missing
            if (empty($data['full_name'])) {
                continue;
            }

            // Prepare user data
            $username = strtolower(str_replace(' ', '', $data['full_name']));
            $email = "{$username}.stu@cktutas.edu.gh";
            $password = password_hash('12345678', PASSWORD_DEFAULT);

            // Check if user already exists
            if (query("SELECT id FROM users WHERE email = :email LIMIT 1", ['email' => $email])) {
                continue;
            }

            $userData = [
                'username' => $username,
                'password' => $password,
                'email' => $email,
                'role' => 'student',
            ];
           // dd($userData);
            $lastId = insertUser($userData);

            if ($lastId) {
                $studentData = [
                    'user_id' => $lastId,
                    'student_id' => generateStudentId(),
                    'full_name' => esc($data['full_name'] ?? ''),
                    'dob' => esc($data['dob'] ?? ''),
                    'gender' => esc($data['gender'] ?? ''),
                    'department' => esc($data['department'] ?? ''),
                    'program_of_study' => esc($data['program_of_study'] ?? ''),
                    'address' => esc($data['address'] ?? null),
                    'phone' => esc($data['phone'] ?? null),
                ];
                insertStudent($studentData);
                $inserted++;
            }
            $count++;
        }

        if ($inserted > 0) {
            return [
                'success' => true,
                'message' => 'Students uploaded successfully.',
                'count' => $inserted
            ];
        } else {
            return [
                'success' => false,
                'message' => 'No valid student data found or all students already exist.',
                'count' => 0
            ];
        }

    } catch (Exception $e) {
        return [
            'success' => false,
            'message' => 'Error processing Excel file: ' . $e->getMessage(),
            'count' => 0
        ];
    }
}
