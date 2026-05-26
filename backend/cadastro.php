<?php

require_once __DIR__ . "/config/session.php";
require_once __DIR__ . "/config/cors.php";
require_once __DIR__ . "/db.php";

$data = json_decode(file_get_contents("php://input"), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(["error" => "JSON inválido"]);
    exit;
}

$nome = trim($data["nome"] ?? "");
$email = trim($data["email"] ?? "");
$senha = $data["senha"] ?? "";

if (!$nome || !$email || !$senha) {
    http_response_code(400);
    echo json_encode(["error" => "Campos obrigatórios"]);
    exit;
}

$stmt = $conn->prepare("SELECT user_id FROM usuarios WHERE email = ?");
$stmt->bind_param("s", $email);
$stmt->execute();
$res = $stmt->get_result();

if ($res->num_rows > 0) {
    http_response_code(409);
    echo json_encode(["error" => "Email já existe"]);
    exit;
}

$user_id = bin2hex(random_bytes(16));
$senhaHash = password_hash($senha, PASSWORD_DEFAULT);

$stmt = $conn->prepare("
    INSERT INTO usuarios (user_id, nome, email, senha, data)
    VALUES (?, ?, ?, ?, NOW())
");

$stmt->bind_param("ssss", $user_id, $nome, $email, $senhaHash);

if ($stmt->execute()) {
    echo json_encode([
        "ok" => true,
        "user_id" => $user_id
    ]);
    exit;
}

http_response_code(500);
echo json_encode([
    "error" => "Erro ao cadastrar"
]);