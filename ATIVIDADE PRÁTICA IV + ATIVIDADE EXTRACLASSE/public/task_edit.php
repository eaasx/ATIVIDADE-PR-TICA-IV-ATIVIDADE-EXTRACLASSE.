<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireAuth();
$pdo = getPDO();
$id = intval($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM tarefas WHERE id = ? AND usuario_id = ?");
$stmt->execute([$id, $_SESSION['user']['id']]);
$task = $stmt->fetch();
if (!$task) {
    header('Location: tasks.php');
    exit;
}
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $titulo = trim($_POST['titulo'] ?? '');
    $descricao = trim($_POST['descricao'] ?? '');
    if ($titulo === '') $errors[] = "Título obrigatório";
    if (empty($errors)) {
        $stmt = $pdo->prepare("UPDATE tarefas SET titulo = ?, descricao = ? WHERE id = ? AND usuario_id = ?");
        $stmt->execute([$titulo, $descricao, $id, $_SESSION['user']['id']]);
        header('Location: tasks.php');
        exit;
    }
}
include __DIR__ . '/../includes/header.php';
?>
<h2>Editar tarefa</h2>
<?php foreach($errors as $e): ?><div class="error"><?=htmlspecialchars($e)?></div><?php endforeach; ?>
<form method="post">
  <label>Título <input name="titulo" value="<?=htmlspecialchars($task['titulo'])?>"></label>
  <label>Descrição <textarea name="descricao"><?=htmlspecialchars($task['descricao'])?></textarea></label>
  <button>Atualizar</button>
</form>
<?php include __DIR__ . '/../includes/footer.php'; ?>
