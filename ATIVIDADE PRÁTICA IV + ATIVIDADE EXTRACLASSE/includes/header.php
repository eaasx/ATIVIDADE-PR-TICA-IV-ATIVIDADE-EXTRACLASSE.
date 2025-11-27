<?php
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!doctype html>
<html lang="pt-BR">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width,initial-scale=1">
  <title>To-Do App</title>
  <link rel="stylesheet" href="assets/css/style.css">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body>
<nav class="navbar">
  <a class="brand" href="index.php">To-Do</a>
  <div class="nav-links">
  <?php if (!empty($_SESSION['user'])): ?>
    <span>Olá, <?=htmlspecialchars($_SESSION['user']['nome'])?></span>
    <a href="tasks.php">Tarefas</a>
    <a href="logout.php">Sair</a>
  <?php else: ?>
    <a href="login.php">Entrar</a>
    <a href="register.php">Registrar</a>
  <?php endif; ?>
  </div>
</nav>
<main class="container">
