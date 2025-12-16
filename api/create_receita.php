<?php
// api/create_receita.php
require_once '../src/db.php';
require_once '../src/auth.php';
require_once '../src/utils.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Método não permitido'], 405);
}

$input = getJsonInput();

if (!isset($input['descricao']) || !isset($input['valor']) || !isset($input['categoria']) || !isset($input['data'])) {
    jsonResponse(['error' => 'Dados incompletos'], 400);
}

$descricao = sanitize($input['descricao']);
$valor = floatval($input['valor']);
$categoria = sanitize($input['categoria']);
$data = $input['data'];

try {
    $stmt = $pdo->prepare("INSERT INTO receitas (user_id, descricao, valor, categoria, data) VALUES (?, ?, ?, ?, ?)");
    $stmt->execute([$_SESSION['user_id'], $descricao, $valor, $categoria, $data]);
    jsonResponse(['message' => 'Receita adicionada com sucesso!']);
} catch (PDOException $e) {
    jsonResponse(['error' => 'Erro ao adicionar receita: ' . $e->getMessage()], 500);
}
?>