<?php
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/config.php';
session_start();

$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $nome = trim($_POST['nome'] ?? '');
    $email = filter_var($_POST['email'] ?? '', FILTER_VALIDATE_EMAIL);
    $senha = $_POST['senha'] ?? '';
    if (!$nome) $errors[] = "Nome obrigatório";
    if (!$email) $errors[] = "Email inválido";
    if (strlen($senha) < 6) $errors[] = "Senha deve ter pelo menos 6 caracteres";

    if (empty($errors)) {
        $pdo = getPDO();
        $exists = $pdo->prepare("SELECT id FROM usuarios WHERE email = ?");
        $exists->execute([$email]);
        if ($exists->fetch()) {
            $errors[] = "Email já cadastrado";
        } else {
            $hash = password_hash($senha, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO usuarios (nome, email, senha) VALUES (?, ?, ?)");
            $stmt->execute([$nome, $email, $hash]);
            header('Location: login.php');
            exit;
        }
    }
}

include __DIR__ . '/../includes/header.php';
?>
<h2>Registrar</h2>
<?php if ($errors): foreach($errors as $e): ?>
  <div class="error"><?=htmlspecialchars($e)?></div>
<?php endforeach; endif; ?>
<form method="post" novalidate>
  <label>Nome <input name="nome" value="<?=htmlspecialchars($_POST['nome'] ?? '')?>"></label>
  <label>Email <input name="email" value="<?=htmlspecialchars($_POST['email'] ?? '')?>"></label>
  <label>Senha <input name="senha" type="password"></label>
  <button>Registrar</button>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
