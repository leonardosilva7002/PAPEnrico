<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $acao = $_POST['acao'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    if ($acao === 'toggle') {
        db()->prepare('UPDATE utilizadores SET ativo = 1 - ativo WHERE id = ?')->execute([$id]);
        flash('success', 'Estado da conta atualizado.');
    } elseif ($acao === 'apagar') {
        $n = db()->prepare('SELECT COUNT(*) FROM encomendas WHERE utilizador_id = ?'); $n->execute([$id]);
        if ($n->fetchColumn() > 0) flash('error', 'Esta conta tem encomendas e não pode ser apagada. Desativa-a em vez disso.');
        else { db()->prepare('DELETE FROM utilizadores WHERE id = ?')->execute([$id]); flash('success', 'Utilizador apagado.'); }
    }
    redirect('admin/utilizadores.php');
}
$pageTitle = 'Utilizadores'; $active = 'utilizadores';
require __DIR__ . '/includes/header.php';
$q = trim($_GET['q'] ?? '');
$st = db()->prepare("SELECT u.*, (SELECT COUNT(*) FROM encomendas WHERE utilizador_id = u.id) AS n_enc,
    (SELECT COALESCE(SUM(total),0) FROM encomendas WHERE utilizador_id = u.id AND estado <> 'cancelada') AS gasto
  FROM utilizadores u WHERE (? = '' OR u.nome LIKE CONCAT('%', ?, '%') OR u.email LIKE CONCAT('%', ?, '%')) ORDER BY u.criado_em DESC");
$st->execute([$q, $q, $q]); $rows = $st->fetchAll();
?>
<div class="top-row"><div><h1>Utilizadores</h1><p class="sub" style="margin:0"><?= count($rows) ?> cliente(s)</p></div>
  <form class="inline-form"><input name="q" value="<?= e($q) ?>" placeholder="Pesquisar nome ou email"><button class="btn small ghost">Pesquisar</button></form></div>
<div class="table-wrap"><table><thead><tr><th>Nome</th><th>Email</th><th>Telefone</th><th>Encomendas</th><th>Total gasto</th><th>Registo</th><th>Ativo</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
  <td><strong><?= e($r['nome']) ?></strong></td><td><?= e($r['email']) ?></td><td><?= e($r['telefone'] ?? '—') ?></td>
  <td><?= (int)$r['n_enc'] ?></td><td><?= money($r['gasto']) ?></td><td><?= date('d/m/Y', strtotime($r['criado_em'])) ?></td>
  <td><span class="status <?= $r['ativo'] ? 'sim' : 'nao' ?>"><?= $r['ativo'] ? 'Sim' : 'Não' ?></span></td>
  <td><div class="actions">
    <form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="toggle"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn small ghost"><?= $r['ativo'] ? 'Desativar' : 'Ativar' ?></button></form>
    <?php if (!$r['n_enc']): ?><form method="post" data-confirm="Apagar este utilizador?"><?= csrf_field() ?><input type="hidden" name="acao" value="apagar"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn small danger">Apagar</button></form><?php endif; ?>
  </div></td>
</tr><?php endforeach; if (!$rows): ?><tr><td colspan="8" style="color:var(--muted)">Nenhum utilizador encontrado.</td></tr><?php endif; ?></tbody></table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
