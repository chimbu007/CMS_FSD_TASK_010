<?php

$host = "localhost";
$username = "root";
$password = "";
$database = "hospital_db";

$conn = new mysqli($host, $username, $password, $database);

if ($conn->connect_error) {
    http_response_code(500);
    header("Content-Type: application/json");
    echo json_encode([
        "status" => false,
        "message" => "Database connection failed: " . $conn->connect_error,
        "data" => null
    ]);
    exit;
}

$conn->set_charset("utf8mb4");