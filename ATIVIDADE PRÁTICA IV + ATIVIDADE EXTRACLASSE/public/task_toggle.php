<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireAuth();
$id = intval($_GET['id'] ?? 0);
$pdo = getPDO();
$stmt = $pdo->prepare("UPDATE tarefas SET concluida = 1 WHERE id = ? AND usuario_id = ?");
$stmt->execute([$id, $_SESSION['user']['id']]);
header('Location: index.php');
exit;
