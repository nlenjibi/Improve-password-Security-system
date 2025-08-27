<?php

// Ensure session is started
function ensureSessionStarted()
{
    if (session_status() !== PHP_SESSION_ACTIVE) {
        session_start();
    }
}

// Check if user is logged in
function isLoggedIn()
{
    ensureSessionStarted();
    return !empty($_SESSION['USER']);
}

/**
 * Check if user has a specific role or roles.
 * Accepts a string (single role), comma-separated string, or array of roles.
 */
function isUser($role = null)
{
    ensureSessionStarted();
    $userRole = $_SESSION['USER']['role'] ?? null;
    if (!$userRole || !$role) return false;

    // If $role is array, check if user role is in array
    if (is_array($role)) {
        return in_array($userRole, $role, true);
    }

    // If $role is a comma-separated string, convert to array
    if (is_string($role) && strpos($role, ',') !== false) {
        $roles = array_map('trim', explode(',', $role));
        return in_array($userRole, $roles, true);
    }

    // Otherwise, compare as string
    return $userRole === $role;
}

// Role helpers
function isAdmin($role = null) {
    $roles = $role ?? 'admin';
    return isUser($roles);
}
function isStaff($role = null) {
    $roles = $role ?? 'staff';
    return isUser($roles);
}
function isStudent($role = null) {
    $roles = $role ?? 'student';
    return isUser($roles);
}

/**
 * Authorize by role(s).
 * Accepts a string (single role), comma-separated string, or array of roles.
 */
function authorize($role = null)
{
    if ($role === null) {
        http_response_code(403);
        session('error', 'You do not have permission to access this page.');
        redirect('home');
        exit;
    }

    // Accept array, comma-separated string, or string
    $allowedRoles = $role;
    if (is_string($allowedRoles) && strpos($allowedRoles, ',') !== false) {
        $allowedRoles = array_map('trim', explode(',', $allowedRoles));
    } elseif (!is_array($allowedRoles)) {
        $allowedRoles = [$allowedRoles];
    }

    if (isUser($allowedRoles)) return true;

    http_response_code(403);
    session('error', 'You do not have permission to access this page.');
    redirect('home');
    exit;
}

/**
 * Authorize user by allowed roles.
 * Accepts a string (single role), comma-separated string, or array of roles.
 */
function authorizeUser($allowedRoles)
{
    ensureSessionStarted();
    authorize($allowedRoles);
    // Accept array, comma-separated string, or string
    if (is_string($allowedRoles) && strpos($allowedRoles, ',') !== false) {
        $allowedRoles = array_map('trim', explode(',', $allowedRoles));
    } elseif (!is_array($allowedRoles)) {
        $allowedRoles = [$allowedRoles];
    }

    $userRole = $_SESSION['USER']['role'] ?? null;

    // Check session token expiry before role check
    if (!empty($_SESSION['USER']['token']) && $_SESSION['USER']['token'] < time()) {
        logout();
        session('error', 'Your session token expired.');
        redirect('home');
        exit;
    }
    if (isset($_SESSION['USER']['pending_login_user'])) {
        //logout();
        session('error', 'Your have not verify yet.');
        redirect('verification');
        exit;
    }

    if (!$userRole || !in_array($userRole, $allowedRoles, true)) {
        http_response_code(403);
        session('error', 'You do not have permission to access this page.');
        redirect('home');
        exit;
    }

    return true;
}

// Prevent brute force login attempts
function preventBruteForceLogin($data = null)
{
    ensureSessionStarted();
    $formData=[];
    // Use email or username if provided, else fallback to IP
    $identifier = '';
    if (!empty($data['email'])) {
        $formData['email']=strtolower(trim($data['email']));
        $identifier = strtolower(trim($data['email']));
    } elseif (!empty($data['username'])) {
        $formData['username']=strtolower(trim($data['username']));
        $identifier = strtolower(trim($data['username']));
    } 
     elseif (!empty($data['s_id'])) {
        $formData['s_id']=strtolower(trim($data['s_id']));
        $identifier = strtolower(trim($data['s_id']));
    } else {
        $formData['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $identifier = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
    $formData['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $formData['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $key = 'login_attempts_' . md5($identifier);
    $maxAttempts = 8;
    $lockoutTime = 1200; // 20 minutes

    $attempts = $_SESSION[$key] ?? ['count' => 0, 'first_attempt' => time()];
    $formData['login_attemps']=$attempts['count'];
    // dd($formData);
     insertBruteForceAttempt($formData);
   
    // Reset attempts if lockout time has passed since first attempt
    if (time() - $attempts['first_attempt'] > $lockoutTime) {
        $attempts = ['count' => 0, 'first_attempt' => time()];
    }

    // If max attempts reached, lockout
    if ($attempts['count'] >= $maxAttempts) {
        if (time() - $attempts['first_attempt'] < $lockoutTime) {
            http_response_code(429);
            return [
                'status' => 'error',
                'message' => 'Too many login attempts. Please try again in ' . ceil(($lockoutTime - (time() - $attempts['first_attempt'])) / 60) . ' minutes.',
               
            ];
        }
        // Reset after lockout period
        $attempts = ['count' => 0, 'first_attempt' => time()];
    }

    $attempts['count']++;
    $_SESSION[$key] = $attempts;

    return ['status' => 'ok'];
}
function preventBruteForceVerify($data = null)
{
    ensureSessionStarted();
    $formData=[];
    // Use email or username if provided, else fallback to IP
    $identifier = '';
    if (!empty($data['email'])) {
        $formData['email']=strtolower(trim($data['email']));
        $identifier = strtolower(trim($data['email']));
    } elseif (!empty($data['username'])) {
        $formData['username']=strtolower(trim($data['username']));
        $identifier = strtolower(trim($data['username']));
    } 
     elseif (!empty($data['s_id'])) {
        $formData['s_id']=strtolower(trim($data['s_id']));
        $identifier = strtolower(trim($data['s_id']));
    } else {
        $formData['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        $identifier = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    }
    $formData['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
    $formData['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? 'unknown';
    $key = 'login_attempts_' . md5($identifier);
    $maxAttempts = 4;
    $lockoutTime = 1200; // 20 minutes

    $attempts = $_SESSION[$key] ?? ['count' => 0, 'first_attempt' => time()];
    $formData['login_attemps']=$attempts['count'];
    // dd($formData);

   
    // Reset attempts if lockout time has passed since first attempt
    if (time() - $attempts['first_attempt'] > $lockoutTime) {
        $attempts = ['count' => 0, 'first_attempt' => time()];
    }

    // If max attempts reached, lockout
    if ($attempts['count'] >= $maxAttempts) {
        if (time() - $attempts['first_attempt'] < $lockoutTime) {
            http_response_code(429);
            return [
                'status' => 'error',
                'message' => 'Too many login attempts. Please try again in ' . ceil(($lockoutTime - (time() - $attempts['first_attempt'])) / 60) . ' minutes.',
               
            ];
        }
        // Reset after lockout period
        $attempts = ['count' => 0, 'first_attempt' => time()];
    }

    $attempts['count']++;
    $_SESSION[$key] = $attempts;

    return ['status' => 'ok'];
}
function insertBruteForceAttempt($data)
{
    // Insert login attempt for any identifier (email, username, s_id, or IP)
    $query = "INSERT INTO login_attempts (student_id, ip_address, attempt_time,  login_attemps, user_agent) 
              VALUES (:student_id, :ip_address, :attempt_time, :login_attemps, :user_agent)";
    $params = [
        'student_id'    => $data['s_id'] ?? null,
        'ip_address'    => $data['ip_address'] ?? null,
        'attempt_time'  => date('Y-m-d H:i:s'),
       
        'login_attemps' => $data['login_attemps'] ?? 0,
        'user_agent'    => $data['user_agent'] ?? null
    ];
    //dd($params);
    query($query, $params);
}
function logout()
{
    ensureSessionStarted();
    unset($_SESSION['USER']);
    redirect('home');
    exit;
}

// Get current user
function currentUser()
{
    ensureSessionStarted();
    return $_SESSION['USER'] ?? null;
}

function hashPassword($password) {
    return password_hash($password, PASSWORD_ARGON2ID);
}

// Verify password
function verifyPassword($password, $hash) {
    return password_verify($password, $hash);
}

// Generate MFA Code (6 digits)
function generateMfaCode() {
    return rand(100000, 999999);
}
function generateMfaCodeHex() {
    return substr(bin2hex(random_bytes(3)), 0, 6);
}

// Send MFA Code via email (stub)
function sendMfaCodeEmail($email, $code) {
    // In production, use PHPMailer or an API
    mail($email, "Your MFA Code", "Your verification code is: $code");
}

// Generate secure random token
function generateToken($length = 32) {
    return bin2hex(random_bytes($length));
}
function secureSessionStart() {
    $session_name = 'secure_session';
    $secure = false; // set true if using https
    $httponly = true;

    ini_set('session.use_only_cookies', 1);
    $cookieParams = session_get_cookie_params();
    session_set_cookie_params([
        'lifetime' => $cookieParams["lifetime"],
        'path' => $cookieParams["path"],
        'domain' => $cookieParams["domain"],
        'secure' => $secure,
        'httponly' => $httponly,
        'samesite' => 'Strict'
    ]);

    session_name($session_name);
    session_start();
    session_regenerate_id(true);
}