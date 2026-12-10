<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$estados = ['pendente', 'paga', 'enviada', 'concluida', 'cancelada'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0); $novo = $_POST['estado'] ?? '';
    if (in_array($novo, $estados, true)) {
        $pdo = db();
        $pdo->beginTransaction();
        $s = $pdo->prepare('SELECT estado FROM encomendas WHERE id = ? FOR UPDATE'); $s->execute([$id]);
        $atual = $s->fetchColumn();
        if ($atual !== false && $atual !== $novo) {
            // cancelar devolve o stock; reativar uma cancelada volta a retirá-lo
            $delta = 0;
            if ($novo === 'cancelada' && $atual !== 'cancelada') $delta = 1;
            if ($atual === 'cancelada' && $novo !== 'cancelada') $delta = -1;
            if ($delta !== 0) {
                $its = $pdo->prepare('SELECT produto_id, tamanho, quantidade FROM encomenda_itens WHERE encomenda_id = ? AND produto_id IS NOT NULL');
                $its->execute([$id]);
                $upd = $pdo->prepare('UPDATE produto_tamanhos SET stock = GREATEST(0, stock + ?) WHERE produto_id = ? AND tamanho = ?');
                foreach ($its->fetchAll() as $it) $upd->execute([$delta * $it['quantidade'], $it['produto_id'], $it['tamanho']]);
            }
            $pdo->prepare('UPDATE encomendas SET estado = ? WHERE id = ?')->execute([$novo, $id]);
            flash('success', 'Estado atualizado' . ($delta > 0 ? ' e stock reposto.' : '.'));
        }
        $pdo->commit();
    }
    redirect('admin/encomendas.php' . ($id ? '?id=' . $id : ''));
}

$pageTitle = 'Encomendas'; $active = 'encomendas';
require __DIR__ . '/includes/header.php';
$id = (int)($_GET['id'] ?? 0);

if ($id):
  $s = db()->prepare('SELECT e.*, u.email FROM encomendas e JOIN utilizadores u ON u.id = e.utilizador_id WHERE e.id = ?'); $s->execute([$id]); $e = $s->fetch();
  if (!$e) { flash('error', 'Encomenda não encontrada.'); redirect('admin/encomendas.php'); }
  $its = db()->prepare('SELECT * FROM encomenda_itens WHERE encomenda_id = ?'); $its->execute([$id]); $its = $its->fetchAll();
?>
<div class="top-row"><h1>Encomenda #<?= $e['id'] ?></h1><a class="btn ghost small" href="<?= url('admin/encomendas.php') ?>">← Voltar</a></div>
<div class="panel"><h3>Cliente e entrega</h3>
  <p><strong><?= e($e['nome']) ?></strong> · <?= e($e['email']) ?> · <?= e($e['telefone']) ?></p>
  <p style="color:var(--muted)"><?= e($e['morada']) ?>, <?= e($e['codigo_postal']) ?> <?= e($e['cidade']) ?></p>
  <p style="color:var(--muted)">Pagamento: <?= e($e['pagamento']) ?> · <?= date('d/m/Y H:i', strtotime($e['criado_em'])) ?></p></div>
<div class="panel"><h3>Artigos</h3>
  <div class="table-wrap"><table><thead><tr><th>Produto</th><th>Tamanho</th><th>Qtd</th><th>Preço</th><th>Subtotal</th></tr></thead><tbody>
  <?php foreach ($its as $it): ?><tr><td><?= e($it['nome_produto']) ?></td><td><?= e($it['tamanho']) ?></td><td><?= $it['quantidade'] ?></td><td><?= money($it['preco']) ?></td><td><?= money($it['preco'] * $it['quantidade']) ?></td></tr><?php endforeach; ?>
  </tbody></table></div><p style="text-align:right;margin-top:14px;font-size:1.2rem"><strong>Total: <?= money($e['total']) ?></strong></p></div>
<div class="panel"><h3>Estado</h3>
  <form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $e['id'] ?>">
    <select name="estado"><?php foreach ($estados as $es): ?><option <?= $e['estado'] === $es ? 'selected' : '' ?>><?= $es ?></option><?php endforeach; ?></select>
    <button class="btn small">Atualizar</button></form>
  <p class="free-note">Ao marcar como "cancelada" o stock dos artigos é reposto automaticamente.</p></div>
<?php else:
  $rows = db()->query('SELECT e.id, e.total, e.estado, e.criado_em, u.nome FROM encomendas e JOIN utilizadores u ON u.id = e.utilizador_id ORDER BY e.criado_em DESC')->fetchAll(); ?>
<h1>Encomendas</h1><p class="sub"><?= count($rows) ?> encomenda(s)</p>
<div class="table-wrap"><table><thead><tr><th>#</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Data</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr><td>#<?= $r['id'] ?></td><td><?= e($r['nome']) ?></td><td><?= money($r['total']) ?></td><td><span class="status <?= e($r['estado']) ?>"><?= e($r['estado']) ?></span></td><td><?= date('d/m/Y H:i', strtotime($r['criado_em'])) ?></td><td><a class="btn small ghost" href="<?= url('admin/encomendas.php?id=' . $r['id']) ?>">Ver</a></td></tr>
<?php endforeach; if (!$rows): ?><tr><td colspan="6" style="color:var(--muted)">Ainda sem encomendas.</td></tr><?php endif; ?></tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
