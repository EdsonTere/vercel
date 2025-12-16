<?php
// api/list_usuarios.php
require_once '../src/db.php';
require_once '../src/auth.php';
require_once '../src/utils.php';

requireAdmin(); // Somente admin pode acessar

try {
    $stmt = $pdo->query("SELECT id, nome, email, role, created_at FROM users ORDER BY created_at DESC");
    $usuarios = $stmt->fetchAll();
    jsonResponse($usuarios);
} catch (PDOException $e) {
    jsonResponse(['error' => 'Erro ao buscar usuários: ' . $e->getMessage()], 500);
}
?>