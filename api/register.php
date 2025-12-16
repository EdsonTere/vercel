<?php
// api/register.php
require_once '../src/db.php';
require_once '../src/utils.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Método não permitido'], 405);
}

$input = getJsonInput();

if (!isset($input['nome']) || !isset($input['email']) || !isset($input['senha'])) {
    jsonResponse(['error' => 'Dados incompletos'], 400);
}

$nome = sanitize($input['nome']);
$email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
$senha = $input['senha'];

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    jsonResponse(['error' => 'Email inválido'], 400);
}

// Check if email already exists
$stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
$stmt->execute([$email]);
if ($stmt->fetch()) {
    jsonResponse(['error' => 'Email já cadastrado'], 400);
}

$senha_hash = password_hash($senha, PASSWORD_DEFAULT);

try {
    $stmt = $pdo->prepare("INSERT INTO users (nome, email, senha_hash, role) VALUES (?, ?, ?, 'normal')");
    $stmt->execute([$nome, $email, $senha_hash]);
    jsonResponse(['message' => 'Usuário registrado com sucesso!']);
} catch (PDOException $e) {
    jsonResponse(['error' => 'Erro ao registrar usuário: ' . $e->getMessage()], 500);
}
?>