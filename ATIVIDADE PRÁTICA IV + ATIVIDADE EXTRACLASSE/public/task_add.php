<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireAuth();
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    if ($titulo === '') $errors[] = "Título obrigatório";
    if (empty($errors)) {
        $pdo = getPDO();
        $stmt = $pdo->prepare("INSERT INTO tarefas (usuario_id, titulo, descricao) VALUES (?, ?, ?)");
        $stmt->execute([$_SESSION['user']['id'], $titulo, $descricao]);
        header('Location: index.php');
        exit;
    }
}
include __DIR__ . '/../includes/header.php';
?>
<h2>Inserir tarefa</h2>
<?php foreach($errors as $e): ?><div class="error"><?=htmlspecialchars($e)?></div><?php endforeach; ?>
<form method="post">
  <label>Título <input name="titulo" value="<?=htmlspecialchars($_POST['titulo'] ?? '')?>"></label>
  <label>Descrição <textarea name="descricao"><?=htmlspecialchars($_POST['descricao'] ?? '')?></textarea></label>
  <button>Salvar</button>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
