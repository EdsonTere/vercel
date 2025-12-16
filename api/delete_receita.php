<?php
// api/delete_receita.php
require_once '../src/db.php';
require_once '../src/auth.php';
require_once '../src/utils.php';

requireLogin();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Método não permitido'], 405);
}

$input = getJsonInput();

if (!isset($input['id'])) {
    jsonResponse(['error' => 'ID não fornecido'], 400);
}

$id = intval($input['id']);
$user_id = $_SESSION['user_id'];

try {
    // Garante que só deleta se pertencer ao usuário
    $stmt = $pdo->prepare("DELETE FROM receitas WHERE id = ? AND user_id = ?");
    $stmt->execute([$id, $user_id]);

    if ($stmt->rowCount() > 0) {
        jsonResponse(['message' => 'Receita excluída com sucesso!']);
    } else {
        jsonResponse(['error' => 'Receita não encontrada ou sem permissão'], 404);
    }
} catch (PDOException $e) {
    jsonResponse(['error' => 'Erro ao excluir receita: ' . $e->getMessage()], 500);
}
?>