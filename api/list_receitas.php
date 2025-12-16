<?php
// api/list_receitas.php
require_once '../src/db.php';
require_once '../src/auth.php';
require_once '../src/utils.php';

requireLogin();

$user_id = $_SESSION['user_id'];
$where = "WHERE user_id = ?";
$params = [$user_id];

// Filtros opcionais via GET
if (isset($_GET['categoria']) && !empty($_GET['categoria'])) {
    $where .= " AND categoria = ?";
    $params[] = $_GET['categoria'];
}

if (isset($_GET['data_inicio']) && !empty($_GET['data_inicio'])) {
    $where .= " AND data >= ?";
    $params[] = $_GET['data_inicio'];
}

if (isset($_GET['data_fim']) && !empty($_GET['data_fim'])) {
    $where .= " AND data <= ?";
    $params[] = $_GET['data_fim'];
}

try {
    $stmt = $pdo->prepare("SELECT * FROM receitas $where ORDER BY data DESC, id DESC");
    $stmt->execute($params);
    $receitas = $stmt->fetchAll();
    jsonResponse($receitas);
} catch (PDOException $e) {
    jsonResponse(['error' => 'Erro ao buscar receitas: ' . $e->getMessage()], 500);
}
?>