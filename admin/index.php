<?php
$pageTitle = 'Dashboard'; $active = 'index';
require __DIR__ . '/includes/header.php';
$n = fn($sql) => db()->query($sql)->fetchColumn();
$low = db()->query("SELECT p.id, p.nome, t.tamanho, t.stock FROM produto_tamanhos t JOIN produtos p ON p.id = t.produto_id WHERE t.stock <= 3 AND p.ativo = 1 ORDER BY t.stock, p.nome LIMIT 10")->fetchAll();
$recent = db()->query("SELECT e.id, e.total, e.estado, e.criado_em, u.nome FROM encomendas e JOIN utilizadores u ON u.id = e.utilizador_id ORDER BY e.criado_em DESC LIMIT 6")->fetchAll();
?>
<h1>Dashboard</h1><p class="sub">Resumo da loja</p>
<div class="stats">
  <div class="stat"><b><?= $n('SELECT COUNT(*) FROM produtos') ?></b><span>Produtos</span></div>
  <div class="stat"><b><?= $n("SELECT COUNT(*) FROM encomendas WHERE estado = 'pendente'") ?></b><span>Encomendas pendentes</span></div>
  <div class="stat"><b><?= $n('SELECT COUNT(*) FROM utilizadores') ?></b><span>Clientes</span></div>
  <div class="stat"><b><?= money($n("SELECT COALESCE(SUM(total),0) FROM encomendas WHERE estado <> 'cancelada'")) ?></b><span>Vendas</span></div>
</div>
<div class="panel"><h3>Últimas encomendas</h3>
  <div class="table-wrap"><table><thead><tr><th>#</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Data</th></tr></thead><tbody>
  <?php foreach ($recent as $r): ?><tr><td><a href="<?= url('admin/encomendas.php?id=' . $r['id']) ?>">#<?= $r['id'] ?></a></td><td><?= e($r['nome']) ?></td><td><?= money($r['total']) ?></td><td><span class="status <?= e($r['estado']) ?>"><?= e($r['estado']) ?></span></td><td><?= date('d/m/Y H:i', strtotime($r['criado_em'])) ?></td></tr>
  <?php endforeach; if (!$recent): ?><tr><td colspan="5" style="color:var(--muted)">Sem encomendas ainda.</td></tr><?php endif; ?></tbody></table></div></div>
<div class="panel"><h3>Stock baixo (≤ 3)</h3>
  <?php if ($low): ?><div class="table-wrap"><table><thead><tr><th>Produto</th><th>Tamanho</th><th>Stock</th><th></th></tr></thead><tbody>
  <?php foreach ($low as $l): ?><tr><td><?= e($l['nome']) ?></td><td><?= e($l['tamanho']) ?></td><td><?= $l['stock'] ?></td><td><a class="btn small ghost" href="<?= url('admin/produto_form.php?id=' . $l['id']) ?>">Editar</a></td></tr><?php endforeach; ?>
  </tbody></table></div><?php else: ?><p style="color:var(--muted)">Tudo com stock confortável.</p><?php endif; ?></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
