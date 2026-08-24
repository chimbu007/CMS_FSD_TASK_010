<?php

require_once __DIR__ . "/../helpers/Response.php";

class CsrfMiddleware
{
    public static function init()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        if (empty($_SESSION['csrf_token'])) {
            $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
        }

        return $_SESSION['csrf_token'];
    }

    public static function getToken()
    {
        return self::init();
    }

    public static function verify()
    {
        self::init();

        $method = $_SERVER['REQUEST_METHOD'] ?? 'GET';

        if (in_array(strtoupper($method), ['POST', 'PUT', 'DELETE'])) {
            $headers = function_exists('getallheaders') ? getallheaders() : [];
            $csrfToken = '';

            foreach ($headers as $name => $value) {
                if (strtolower($name) === 'x-csrf-token') {
                    $csrfToken = $value;
                    break;
                }
            }

            if (!$csrfToken && isset($_SERVER['HTTP_X_CSRF_TOKEN'])) {
                $csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'];
            }

            if (
                empty($csrfToken) ||
                empty($_SESSION['csrf_token']) ||
                !hash_equals($_SESSION['csrf_token'], $csrfToken)
            ) {
                Response::json(
                    false,
                    "Invalid CSRF token",
                    null,
                    403
                );
            }
        }
    }
}
