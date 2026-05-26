<?php
require_once __DIR__ . '/app.php';

header("Content-Type: application/json; charset=utf-8");

header("Access-Control-Allow-Origin: " . FRONTEND_URL);

header("Access-Control-Allow-Credentials: true");

header("Access-Control-Allow-Headers: Content-Type");

header("Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS");

if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
    http_response_code(200);
    exit;
}