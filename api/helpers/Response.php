<?php

class Response
{
    public static function json($status, $message, $data = null, $httpCode = 200)
    {
        http_response_code($httpCode);

        $csrfToken = isset($_SESSION['csrf_token']) ? $_SESSION['csrf_token'] : null;
        if ($csrfToken) {
            header("X-CSRF-Token: " . $csrfToken);
        }

        $payload = [
            "status" => $status,
            "message" => $message,
            "data" => $data
        ];

        if ($csrfToken) {
            $payload["csrf_token"] = $csrfToken;
        }

        echo json_encode($payload);

        exit;
    }
}
