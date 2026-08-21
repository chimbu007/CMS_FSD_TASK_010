<?php

class Response
{
    public static function json($status, $message, $data = null, $httpCode = 200)
    {
        http_response_code($httpCode);

        echo json_encode([
            "status" => $status,
            "message" => $message,
            "data" => $data
        ]);

        exit;
    }
}
