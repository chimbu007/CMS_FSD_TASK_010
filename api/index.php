<?php

require_once __DIR__ . "/config/env.php";
require_once __DIR__ . "/middlewares/JsonMiddleware.php";
require_once __DIR__ . "/middlewares/CsrfMiddleware.php";
require_once __DIR__ . "/config/database.php";
require_once __DIR__ . "/helpers/Response.php";
require_once __DIR__ . "/controllers/PatientController.php";

CsrfMiddleware::init();

$request = $_GET['request'] ?? '';

if (empty($request)) {
    $uri = parse_url($_SERVER['REQUEST_URI'] ?? '', PHP_URL_PATH);
    $uri = urldecode($uri);

    $apiPos = strpos($uri, '/api/');
    if ($apiPos !== false) {
        $request = substr($uri, $apiPos + 5);
    }
}

$request = trim($request, '/');

if ($request === '' || $request === 'index.php') {
    $request = 'patients';
}

$parts = explode('/', $request);

$resource = $parts[0] ?? '';
$id = (isset($parts[1]) && $parts[1] !== '') ? $parts[1] : null;

if ($resource === 'index.php') {
    $resource = $parts[1] ?? 'patients';
    $id = (isset($parts[2]) && $parts[2] !== '') ? $parts[2] : null;
}

$controller = new PatientController($conn);

if ($resource === 'csrf-token') {
    $controller->getCsrfToken();
}

if ($resource !== 'patients') {
    Response::json(
        false,
        "Endpoint not found",
        null,
        404
    );
}

if ($id !== null && !is_numeric($id)) {
    Response::json(
        false,
        "Invalid patient ID",
        null,
        400
    );
}

CsrfMiddleware::verify();

$controller->handle(
    $_SERVER['REQUEST_METHOD'] ?? 'GET',
    $id
);