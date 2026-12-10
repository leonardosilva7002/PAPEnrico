<?php
require_once __DIR__ . '/../includes/functions.php';
header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
    http_response_code(400);
    echo json_encode(['ok' => false, 'message' => 'Pedido inválido.']); exit;
}
[$ok, $msg] = cart_add((int)($_POST['produto_id'] ?? 0), trim($_POST['tamanho'] ?? ''), (int)($_POST['qty'] ?? 1));
echo json_encode(['ok' => $ok, 'message' => $msg, 'count' => cart_count()]);
