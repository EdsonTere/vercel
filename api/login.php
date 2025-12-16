<?php
// api/login.php
require_once '../src/db.php';
require_once '../src/auth.php'; // Starts session
require_once '../src/utils.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Método não permitido'], 405);
}

$input = getJsonInput();

if (!isset($input['email']) || !isset($input['senha'])) {
    jsonResponse(['error' => 'Dados incompletos'], 400);
}

$email = filter_var($input['email'], FILTER_SANITIZE_EMAIL);
$senha = $input['senha'];

try {
    $stmt = $pdo->prepare("SELECT id, nome, senha_hash, role FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if ($user && password_verify($senha, $user['senha_hash'])) {
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_nome'] = $user['nome'];
        $_SESSION['role'] = $user['role'];

        jsonResponse([
            'message' => 'Login realizado com sucesso!',
            'user' => [
                'id' => $user['id'],
                'nome' => $user['nome'],
                'role' => $user['role']
            ]
        ]);
    } else {
        jsonResponse(['error' => 'Credenciais inválidas'], 401);
    }
} catch (PDOException $e) {
    jsonResponse(['error' => 'Erro no servidor: ' . $e->getMessage()], 500);
}
?>