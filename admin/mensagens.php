<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['acao'] ?? '') === 'apagar') { db()->prepare('DELETE FROM mensagens WHERE id = ?')->execute([$id]); flash('success', 'Mensagem apagada.'); redirect('admin/mensagens.php'); }
    if (($_POST['acao'] ?? '') === 'toggle') db()->prepare('UPDATE mensagens SET lida = 1 - lida WHERE id = ?')->execute([$id]);
    redirect('admin/mensagens.php' . ($id && ($_POST['acao'] ?? '') === 'toggle' ? '?id=' . $id : ''));
}
$pageTitle = 'Mensagens'; $active = 'mensagens';
$id = (int)($_GET['id'] ?? 0);
if ($id) db()->prepare('UPDATE mensagens SET lida = 1 WHERE id = ?')->execute([$id]);   // abrir marca como lida
require __DIR__ . '/includes/header.php';

if ($id):
  $s = db()->prepare('SELECT * FROM mensagens WHERE id = ?'); $s->execute([$id]); $m = $s->fetch();
  if (!$m) { flash('error', 'Mensagem não encontrada.'); redirect('admin/mensagens.php'); }
?>
<div class="top-row"><h1><?= e($m['assunto']) ?></h1><a class="btn ghost small" href="<?= url('admin/mensagens.php') ?>">← Voltar</a></div>
<div class="panel">
  <p><strong><?= e($m['nome']) ?></strong> · <a href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Re: ' . $m['assunto']) ?>" style="text-decoration:underline"><?= e($m['email']) ?></a> · <?= date('d/m/Y H:i', strtotime($m['criado_em'])) ?></p><br>
  <p class="msg-body"><?= e($m['mensagem']) ?></p>
</div>
<div class="actions">
  <a class="btn" href="mailto:<?= e($m['email']) ?>?subject=<?= rawurlencode('Re: ' . $m['assunto']) ?>">Responder por email</a>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="toggle"><input type="hidden" name="id" value="<?= $m['id'] ?>"><button class="btn ghost">Marcar como <?= $m['lida'] ? 'não lida' : 'lida' ?></button></form>
  <form method="post" data-confirm="Apagar esta mensagem?"><?= csrf_field() ?><input type="hidden" name="acao" value="apagar"><input type="hidden" name="id" value="<?= $m['id'] ?>"><button class="btn danger">Apagar</button></form>
</div>
<?php else: $rows = db()->query('SELECT * FROM mensagens ORDER BY lida, criado_em DESC')->fetchAll(); ?>
<h1>Mensagens</h1><p class="sub">Recebidas pelo formulário de contactos</p>
<div class="table-wrap"><table><thead><tr><th>De</th><th>Assunto</th><th>Data</th><th>Estado</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
  <td><?= $r['lida'] ? '' : '<strong>' ?><?= e($r['nome']) ?><br><small style="color:var(--muted)"><?= e($r['email']) ?></small><?= $r['lida'] ? '' : '</strong>' ?></td>
  <td><?= e($r['assunto']) ?></td><td><?= date('d/m/Y H:i', strtotime($r['criado_em'])) ?></td>
  <td><span class="status <?= $r['lida'] ? 'sim' : '' ?>"><?= $r['lida'] ? 'lida' : 'nova' ?></span></td>
  <td><a class="btn small ghost" href="<?= url('admin/mensagens.php?id=' . $r['id']) ?>">Abrir</a></td>
</tr><?php endforeach; if (!$rows): ?><tr><td colspan="5" style="color:var(--muted)">Sem mensagens.</td></tr><?php endif; ?></tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
