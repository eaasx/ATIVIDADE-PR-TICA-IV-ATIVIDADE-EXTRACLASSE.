<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireAuth();

$pdo = getPDO();
$user_id = $_SESSION['user']['id'];
$q = trim($_GET['q'] ?? '');
$status = isset($_GET['status']) ? $_GET['status'] : ''; 

$params = [$user_id];
$sql = "SELECT id, titulo, descricao, concluida, data_criacao FROM tarefas WHERE usuario_id = ?";

if ($status === '0' || $status === '1') {
    $sql .= " AND concluida = ?";
    $params[] = $status;
}

if ($q !== '') {
    $sql .= " AND (titulo LIKE ? OR descricao LIKE ?)";
    $like = "%$q%";
    $params[] = $like;
    $params[] = $like;
}

$sql .= " ORDER BY data_criacao DESC";
$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$tasks = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<h2>Minhas tarefas</h2>
<a href="index.php" class="btn-voltar">← Voltar para o início</a>

<form method="get" class="filter-form">
  <input name="q" placeholder="Buscar..." value="<?=htmlspecialchars($q)?>">
  <select name="status">
    <option value="">Todos</option>
    <option value="0" <?= $status === '0' ? 'selected' : '' ?>>Pendentes</option>
    <option value="1" <?= $status === '1' ? 'selected' : '' ?>>Concluídas</option>
  </select>
  <button>Filtrar</button>
  <a href="task_add.php">Nova tarefa</a>
</form>

<?php if (empty($tasks)): ?>
  <p>Nenhuma tarefa encontrada.</p>
<?php else: ?>
  <ul class="task-list">
    <?php foreach($tasks as $t): ?>
      <li class="<?= $t['concluida'] ? 'done' : 'pending' ?>">
        <strong><?=htmlspecialchars($t['titulo'])?></strong>
        <div><?=htmlspecialchars($t['descricao'])?></div>
        <small><?=htmlspecialchars($t['data_criacao'])?></small>
        <div class="actions">
          <?php if (!$t['concluida']): ?>
            <a href="task_toggle.php?id=<?=urlencode($t['id'])?>">Marcar concluída</a>
          <?php endif; ?>
          <a href="task_edit.php?id=<?=urlencode($t['id'])?>">Editar</a>
          <a href="task_delete.php?id=<?=urlencode($t['id'])?>" onclick="return confirm('Remover?')">Remover</a>
        </div>
      </li>
    <?php endforeach; ?>
  </ul>
<?php endif; ?>

<?php include __DIR__ . '/../includes/footer.php'; ?>
