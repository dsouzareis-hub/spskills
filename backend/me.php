<?php

require_once __DIR__ . "/config/session.php";
require_once __DIR__ . "/config/cors.php";
require_once __DIR__ . "/db.php";

if (!isset($_SESSION["user_id"])) {

    http_response_code(401);

    echo json_encode([
        "ok" => false
    ]);

    exit;
}

$user_id = $_SESSION["user_id"];

$stmt = $conn->prepare("
    SELECT 
        id,
        nome,
        email,
        user_id
    FROM usuarios
    WHERE user_id = ?
");

$stmt->bind_param("s", $user_id);

$stmt->execute();

$user = $stmt->get_result()->fetch_assoc();

echo json_encode([
    "ok" => true,
    "user" => $user
]);