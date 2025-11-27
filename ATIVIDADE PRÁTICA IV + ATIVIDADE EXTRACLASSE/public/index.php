<?php
require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
requireAuth();
$pdo = getPDO();
$user_id = $_SESSION['user']['id'];

// total pendentes
$stmt = $pdo->prepare("SELECT COUNT(*) FROM tarefas WHERE usuario_id = ? AND concluida = 0");
$stmt->execute([$user_id]);
$pendentes = (int)$stmt->fetchColumn();

// total concluidas
$stmt = $pdo->prepare("SELECT COUNT(*) FROM tarefas WHERE usuario_id = ? AND concluida = 1");
$stmt->execute([$user_id]);
$concluidas = (int)$stmt->fetchColumn();

// listar pendentes (para exibir embaixo do gráfico)
$stmt = $pdo->prepare("SELECT id, titulo, descricao, data_criacao FROM tarefas WHERE usuario_id = ? AND concluida = 0 ORDER BY data_criacao ASC");
$stmt->execute([$user_id]);
$listaPendentes = $stmt->fetchAll();

include __DIR__ . '/../includes/header.php';
?>
<h2>Dashboard</h2>
<div class="grid">
  <div class="card">
    <canvas id="statusChart" width="400" height="200"></canvas>
  </div>
  <div class="card">
    <h3>Tarefas pendentes</h3>
    <?php if (empty($listaPendentes)): ?>
      <p>Sem tarefas pendentes.</p>
    <?php else: ?>
      <ul>
      <?php foreach($listaPendentes as $t): ?>
        <li>
          <strong><?=htmlspecialchars($t['titulo'])?></strong><br>
          <small><?=htmlspecialchars($t['descricao'])?></small><br>
          <a href="task_toggle.php?id=<?=urlencode($t['id'])?>">Marcar como concluída</a> |
          <a href="task_edit.php?id=<?=urlencode($t['id'])?>">Editar</a> |
          <a href="task_delete.php?id=<?=urlencode($t['id'])?>" onclick="return confirm('Remover?')">Remover</a>
        </li>
      <?php endforeach; ?>
      </ul>
    <?php endif; ?>
    <p><a href="task_add.php">Inserir nova tarefa</a> | <a href="tasks.php">Ver todas</a></p>
  </div>
</div>

<script>
const pendentes = <?= json_encode($pendentes) ?>;
const concluidas = <?= json_encode($concluidas) ?>;
const ctx = document.getElementById('statusChart');
new Chart(ctx, {
    type: 'doughnut',
    data: {
        labels: ['Pendentes','Concluídas'],
        datasets: [{
            data: [pendentes, concluidas],
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false
    }
});
</script>

<?php include __DIR__ . '/../includes/footer.php'; ?>
