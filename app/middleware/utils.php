<?php
// File: app/middleware/Utils.php

namespace App\Middleware;

use DateTime;
use Exception;

class Utils
{
    // === SECURITY FUNCTIONS ===

    /**
     * Sanitize input for safe output.
     * @param mixed $input
     * @return mixed
     */
    public static function sanitizeInput($input)
    {
        if (is_array($input)) {
            return array_map([self::class, 'sanitizeInput'], $input);
        }
        return htmlspecialchars(trim((string)$input), ENT_QUOTES, 'UTF-8');
    }

    /**
     * Validate email address.
     * @param string $email
     * @return bool
     */
    public static function validateEmail($email)
    {
        return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
    }

    /**
     * Generate CSRF token and store in session.
     * @return string
     */
    public static function generateCSRFToken()
    {
        ensureSessionStarted();
        $token= bin2hex(random_bytes(32));
        if ($token) {
            return $token;
        }
        return '';
    }

    /**
     * Verify CSRF token.
     * @param string $token
     * @return bool
     */
    public static function verifyCSRFToken($token)
    {
        return isset($_SESSION['USER']['csrf_token']) && hash_equals($_SESSION['USER']['csrf_token'], $token);
    }

    /**
     * Prevent CSRF attacks by validating the CSRF token.
     * @param string $token
     */
    public static function preventCsrf($token)
    {
        ensureSessionStarted();
        if (!self::verifyCSRFToken($token)) {
            http_response_code(403);
            session('error', 'CSRF token mismatch.');
            redirect('home');
            exit;
        }
    }

  




    // === DATE/TIME FUNCTIONS ===

    /**
     * Format a datetime string.
     * @param string $datetime
     * @param string $format
     * @return string
     */
    public static function formatDateTime($datetime, $format = 'M j, Y g:i A')
    {
        if (empty($datetime)) return 'Never';
        try {
            $date = new DateTime($datetime);
            return $date->format($format);
        } catch (Exception $e) {
            return 'Invalid date';
        }
    }

    /**
     * Get relative time string (e.g., "2 days ago").
     * @param string $datetime
     * @return string
     */
    public static function relativeTime($datetime)
    {
        try {
            $now = new DateTime;
            $then = new DateTime($datetime);
            $diff = $now->diff($then);

            if ($diff->invert === 0) return 'In the future';

            if ($diff->y > 0) return $diff->y . ' year' . ($diff->y > 1 ? 's' : '') . ' ago';
            if ($diff->m > 0) return $diff->m . ' month' . ($diff->m > 1 ? 's' : '') . ' ago';
            if ($diff->d > 0) return $diff->d . ' day' . ($diff->d > 1 ? 's' : '') . ' ago';
            if ($diff->h > 0) return $diff->h . ' hour' . ($diff->h > 1 ? 's' : '') . ' ago';
            if ($diff->i > 0) return $diff->i . ' minute' . ($diff->i > 1 ? 's' : '') . ' ago';
            return 'Just now';
        } catch (Exception $e) {
            return 'Invalid date';
        }
    }

    // === JWT FUNCTIONS ===

    /**
     * Generate a JWT token.
     * @param array $payload
     * @return string
     */
    public static function generateJWT(array $payload)
    {
        $header = json_encode(['typ' => 'JWT', 'alg' => 'HS256']);
        $base64Header = self::base64url_encode($header);
        $base64Payload = self::base64url_encode(json_encode($payload));
        $secret = getenv('JWT_SECRET') ?: 'default_secret';
        $signature = hash_hmac('sha256', "$base64Header.$base64Payload", $secret, true);
        $base64Signature = self::base64url_encode($signature);

        return "$base64Header.$base64Payload.$base64Signature";
    }

    /**
     * Validate a JWT token.
     * @param string $token
     * @return array
     * @throws Exception
     */
    public static function validateJWT($token)
    {
        $tokenParts = explode('.', $token);
        if (count($tokenParts) !== 3) {
            throw new Exception('Invalid token format');
        }

        list($base64Header, $base64Payload, $base64Signature) = $tokenParts;
        $signature = self::base64url_decode($base64Signature);
        $header = json_decode(self::base64url_decode($base64Header), true);
        $payload = json_decode(self::base64url_decode($base64Payload), true);

        if (empty($header['alg']) || $header['alg'] !== 'HS256') {
            throw new Exception('Unsupported algorithm');
        }

        $secret = getenv('JWT_SECRET') ?: 'default_secret';
        $validSignature = hash_hmac('sha256', "$base64Header.$base64Payload", $secret, true);
        if (!hash_equals($signature, $validSignature)) {
            throw new Exception('Invalid signature');
        }

        if (isset($payload['exp']) && $payload['exp'] < time()) {
            throw new Exception('Token expired');
        }

        return $payload;
    }

    /**
     * Base64 URL-safe encoding.
     * @param string $data
     * @return string
     */
    public static function base64url_encode($data)
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Base64 URL-safe decoding.
     * @param string $data
     * @return string
     */
    public static function base64url_decode($data)
    {
        $remainder = strlen($data) % 4;
        if ($remainder) {
            $data .= str_repeat('=', 4 - $remainder);
        }
        return base64_decode(strtr($data, '-_', '+/'));
    }

    // === DATABASE HELPERS ===
    // (No implementation provided)

    /**
     * Get system version.
     * @return string
     */
    public static function getSystemVersion()
    {
        return '3.2.1';
    }

    /**
     * Get current year.
     * @return string
     */
    public static function getCurrentYear()
    {
        return date('Y');
    }
}
