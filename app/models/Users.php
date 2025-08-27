<?php
defined('ROOTPATH') OR exit('Access Denied!');
function getUserById($userId)
{
    $sql = "SELECT * FROM users WHERE id = :id";
    $result = query($sql, ['id' => $userId]);
    return $result ? $result[0] : null;
}
function updateUser($userId, $userData)
{
    $fields = [];
    $params = ['id' => $userId];

    if (isset($userData['username'])) {
        $fields[] = 'username = :username';
        $params['username'] = $userData['username'];
    }

    if (isset($userData['email'])) {
        $fields[] = 'email = :email';
        $params['email'] = $userData['email'];
    }

    if (empty($fields)) {
        return false;
    }

    $sql = "UPDATE users SET " . implode(', ', $fields) . " WHERE id = :id";
    return query($sql, $params);
}

function insertUser($data)
{

    // Hash the password
    $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

    // Prepare SQL statement
    $sql = "INSERT INTO users (username, password, email, role) VALUES (:username, :password, :email, :role)";
    // You likely want to execute the query here, for example:
    return query($sql, $data);
}

function deactivateUser($userId)
{
    $query = "UPDATE users SET is_active = 0 WHERE id = :user_id";
    $params = ['user_id' => $userId];
    return query($query, $params);
}
function activateUser($userId)
{
    $query = "UPDATE users SET is_active = 1 WHERE id = :user_id";
    $params = ['user_id' => $userId];
    return query($query, $params);
}
function changeUserPassword($userId, $newPassword)
{
    // Hash the new password
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

    // Prepare SQL statement
    $sql = "UPDATE users SET password = :password WHERE id = :id";
    $params = [
        'password' => $hashedPassword,
        'id' => $userId
    ];

    // Execute the query
    return query($sql, $params);
}

function getAllUsers()
{
    $sql = "SELECT * FROM users";
    return query($sql);
}
function changeUserRole($userId, $newRole)
{
    $sql = "UPDATE users SET role = :role WHERE id = :id";
    $params = [
        'role' => $newRole,
        'id' => $userId
    ];
    return query($sql, $params);
}
function deleteUser($userId)
{
    $query = "Delete from users  WHERE id = :user_id";
    $params = ['user_id' => $userId];
    return query($query, $params);
}
function updateLastLogin($userId)
{
    $sql = "UPDATE users SET last_login = NOW() WHERE id = :id";
    $params = ['id' => $userId];
    return query($sql, $params);
}
function updateMFACode($data)
{
    $sql = "UPDATE users SET mfa_secret  = :mfa_code, mfa_secret_expires = :expires_at WHERE user_id = :user_id";

    return query($sql, $data);
}
function updateResetlink($data)
{
    $sql = "UPDATE password_resets SET used  = 1 WHERE user_id = :user_id";

    return query($sql, $data);
}
function insertResetToken($data){

    $sql = "INSERT INTO password_resets (user_id, reset_token, expires_at) VALUES (:user_id, :reset_token, :expires_at)";

    return query($sql, $data);
}

function logActivity($userId, $activityType, $description, $ipAddress = null)
{
    // Validate activity type
    $validTypes = ['login', 'logout', 'update', 'error', 'security', 'system', 'activity', 'create', 'delete', 'upload', 'download', 'view','register'];
    if (!in_array($activityType, $validTypes)) {
        throw new InvalidArgumentException("Invalid activity type. Must be one of: " . implode(', ', $validTypes));
    }

    // Get IP address if not provided
    if ($ipAddress === null) {
        $ipAddress = $_SERVER['REMOTE_ADDR'] ??
            $_SERVER['HTTP_X_FORWARDED_FOR'] ??
            $_SERVER['HTTP_X_REAL_IP'] ??
            'unknown';
    }

    // Prepare SQL statement
    $sql = "INSERT INTO activity_logs (user_id, activity_type, description, ip_address, created_at) 
            VALUES (:user_id, :activity_type, :description, :ip_address, NOW())";

    $params = [
        'user_id' => $userId,
        'activity_type' => $activityType,
        'description' => $description,
        'ip_address' => $ipAddress
    ];

    // Execute the query
    return query($sql, $params);
}
function getUserDataById($userId)
{
  

    // Fetch base user data
    $sql = "SELECT * FROM users WHERE user_id = :user_id";
    $userResult = query($sql, ['user_id' => $userId]);

    if (empty($userResult)) {
        return null;
    }

    $user = $userResult;

    return $user;
}
function updateImage($data)
{
    $sql = "UPDATE users SET profile = :profile WHERE id = :id";
    $params = [
        'profile' => $data['profile'],
        'id' => $data['id']
    ];
    return query($sql, $params);
}
function getUserSecurityDataById($userId)
{


    // Get user security settings from user_security_settings table
    $sqlSec = "SELECT privacy_setting, data_sharing, two_factor_enabled, sms_number, email_notifications, login_alerts, session_timeout, password_expiry_days, failed_login_attempts, account_locked_until, last_password_change FROM user_security_settings WHERE user_id = :user_id";
    $secResult = query($sqlSec, ['user_id' => $userId]);

    return $secResult;
}
function UpdateSecuritySettings($data)
{
    // Define allowed fields for update/insert
    $allowedFields = [
        'privacy_setting',
        'data_sharing',
        'two_factor_enabled',
        'sms_number',
        'email_notifications',
        'login_alerts',
        'session_timeout',
        'password_expiry_days',
        'failed_login_attempts',
        'account_locked_until',
        'last_password_change'
    ];

    // Build fields and params dynamically
    $fields = [];
    $params = ['user_id' => $data['id']];
    foreach ($allowedFields as $field) {
        if (isset($data[$field])) {
            $fields[$field] = $data[$field];
            $params[$field] = $data[$field];
        }
    }

    // Check if preferences exist for the user
    $checkSql = "SELECT * FROM user_security_settings WHERE user_id = :user_id";
    $checkResult = query($checkSql, ['user_id' => $data['id']]);

    // Remove empty/null fields from update/insert
    // foreach ($fields as $field => $value) {
    //     if ($value === null || $value === '') {
    //         unset($fields[$field]);
    //         unset($params[$field]);
    //     }
    // }

    // if (empty($fields)) {
    //     // Nothing to update/insert
    //     return false;
    // }

    if (!empty($checkResult)) {
        // Check if all existing fields are empty or null
        $allEmpty = true;
        foreach ($fields as $field => $value) {
            if (isset($checkResult[0][$field]) && $checkResult[0][$field] !== null && $checkResult[0][$field] !== '') {
                $allEmpty = false;
                break;
            }
        }
        if ($allEmpty) {
            // Insert new preferences (replace existing row)
            $columns = array_keys($fields);
            $placeholders = array_map(function ($f) {
                return ":$f"; }, $columns);
            $sql = "REPLACE INTO user_security_settings (user_id, " . implode(', ', $columns) . ") VALUES (:user_id, " . implode(', ', $placeholders) . ")";
        } else {
            // Update existing preferences
            $setParts = [];
            foreach ($fields as $field => $value) {
                $setParts[] = "$field = :$field";
            }
            $sql = "UPDATE user_security_settings SET " . implode(', ', $setParts) . " WHERE user_id = :user_id";
        }
    } else {
        // Insert new preferences
        $columns = array_keys($fields);
        $placeholders = array_map(function ($f) {
            return ":$f"; }, $columns);
        $sql = "INSERT INTO user_security_settings (user_id, " . implode(', ', $columns) . ") VALUES (:user_id, " . implode(', ', $placeholders) . ")";
    }
    return query($sql, $params);
}
function UpdateNotificationSettings($data)
{
    // Define allowed fields for insert
    $allowedFields = [
        'email_notifications_enabled',
        'email_account_changes',
        'email_system_updates',
        'email_student_updates',
        'email_academic_reports',
        'email_promotional',
        'email_security',
        'sms_notifications_enabled',
        'sms_number',
        'sms_urgent_alerts',
        'sms_login_alerts',
        'sms_grade_updates',
        'sms_attendance_alerts',
        'sms_daily_reports',
        'auto_subscribe',
        'digest_mode',
        'quiet_hours',
        'frequency'
    ];

    $fields = [];
    $params = ['user_id' => $data['user_id']];

    foreach ($allowedFields as $field) {
        if (isset($data[$field]) && $data[$field] !== '' && $data[$field] !== null) {
            $fields[$field] = $data[$field];
            $params[$field] = $data[$field];
        }
    }

    // Check if notification settings exist for the user
    $checkSql = "SELECT * FROM notification_settings WHERE user_id = :user_id";
    $checkResult = query($checkSql, ['user_id' => $data['user_id']]);

    if (!empty($checkResult)) {
        // Check if all existing fields are empty or null
        $allEmpty = true;
        foreach ($fields as $field => $value) {
            if (isset($checkResult[0][$field]) && $checkResult[0][$field] !== null && $checkResult[0][$field] !== '') {
                $allEmpty = false;
                break;
            }
        }
        if ($allEmpty) {
            // Insert new preferences (replace existing row)
            $columns = array_keys($fields);
            $placeholders = array_map(function ($f) { return ":$f"; }, $columns);
            $columns[] = 'created_at';
            $columns[] = 'updated_at';
            $placeholders[] = ':created_at';
            $placeholders[] = ':updated_at';
            $params['created_at'] = date('Y-m-d H:i:s');
            $params['updated_at'] = date('Y-m-d H:i:s');
            $sql = "REPLACE INTO notification_settings (user_id, " . implode(', ', $columns) . ") VALUES (:user_id, " . implode(', ', $placeholders) . ")";
        } else {
            // Update existing preferences
            $setParts = [];
            foreach ($fields as $field => $value) {
                $setParts[] = "$field = :$field";
            }
            $setParts[] = "updated_at = :updated_at";
            $params['updated_at'] = date('Y-m-d H:i:s');
            $sql = "UPDATE notification_settings SET " . implode(', ', $setParts) . " WHERE user_id = :user_id";
        }
    } else {
        // Insert new preferences
        $columns = array_keys($fields);
        $placeholders = array_map(function ($f) { return ":$f"; }, $columns);
        $columns[] = 'created_at';
        $columns[] = 'updated_at';
        $placeholders[] = ':created_at';
        $placeholders[] = ':updated_at';
        $params['created_at'] = date('Y-m-d H:i:s');
        $params['updated_at'] = date('Y-m-d H:i:s');
        $sql = "INSERT INTO notification_settings (user_id, " . implode(', ', $columns) . ") VALUES (:user_id, " . implode(', ', $placeholders) . ")";
    }

    return query($sql, $params);
}
function UpdateUnsubscribeAll($userId)
{
    $sql = "UPDATE notification_settings SET 
        email_notifications_enabled = 0,
        email_account_changes = 0,
        email_system_updates = 0,
        email_student_updates = 0,
        email_academic_reports = 0,
        email_promotional = 0,
        email_security = 0,
        sms_notifications_enabled = 0,
        sms_urgent_alerts = 0,
        sms_login_alerts = 0,
        sms_grade_updates = 0,
        sms_attendance_alerts = 0,
        sms_daily_reports = 0,
        auto_subscribe = 0,
        digest_mode = 0,
        updated_at = :updated_at
        WHERE user_id = :user_id";
    $params = [
        'user_id' => $userId,
        'updated_at' => date('Y-m-d H:i:s')
    ];
    return query($sql, $params);
}
function UpdatePassword($data)
{
    if (empty($data['user_id']) || empty($data['password'])) {
        return false;
    }

    // Hash the new password using PASSWORD_DEFAULT for consistency
    $newHash = password_hash($data['password'], PASSWORD_DEFAULT);

    // Update the password field (assuming column name is 'password')
    $sql = "UPDATE users SET password_hash = :password WHERE user_id = :user_id";
    $result = query($sql, [
        'password' => $newHash,
        'user_id' => $data['user_id']
    ]);

    

    return $result;
}
function addPasswordHistory($userId, $passwordHash)
{
    $sql = "INSERT INTO user_password_history (user_id, password_hash) VALUES (:user_id, :password_hash)";
    $params = [
        'user_id' => $userId,
        'password_hash' => $passwordHash
    ];
    return query($sql, $params);
}
function checkPasswordHistory($userId, $newPassword)
{
    $sql = "SELECT password_hash FROM user_password_history WHERE user_id = :user_id ORDER BY id DESC ";
    $params = ['user_id' => $userId];
    $history = query($sql, $params);


    if (!$history) {
        return false;
    }

    foreach ($history as $row) {

        if (password_verify($newPassword, $row['password_hash'])) {
            return true;
        }
    }
    return false;
}
function getUserNotificationSettingsById($id)
{
    $sql = "SELECT * FROM notification_settings WHERE user_id = :user_id";
    $params = ['user_id' => $id];
    $result = query($sql, $params);
    return $result ? $result[0] : [];
}
function getUserNotificationStatsById($id)
{
    $sql = "SELECT * FROM notification_stats WHERE user_id = :user_id";
    $params = ['user_id' => $id];
    $result = query($sql, $params);
    return $result ? $result[0] : [];
}