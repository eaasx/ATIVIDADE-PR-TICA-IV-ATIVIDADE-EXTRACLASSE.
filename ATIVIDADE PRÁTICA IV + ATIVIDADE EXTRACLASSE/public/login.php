<?php
require_once __DIR__ . '/../includes/auth.php';
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = filter_var($_POST['email'] ?? '', FILTER_SANITIZE_EMAIL);
    $senha = $_POST['senha'] ?? '';
    if (loginUser($email, $senha)) {
        header('Location: index.php');
        exit;
    } else {
        $errors[] = "Credenciais inválidas";
    }
}
include __DIR__ . '/../includes/header.php';
?>
<h2>Login</h2>
<?php if ($errors): foreach($errors as $e): ?>
  <div class="error"><?=htmlspecialchars($e)?></div>
<?php endforeach; endif; ?>
<form method="post" novalidate>
  <label>Email <input name="email" value="<?=htmlspecialchars($_POST['email'] ?? '')?>"></label>
  <label>Senha <input name="senha" type="password"></label>
  <button>Entrar</button>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
