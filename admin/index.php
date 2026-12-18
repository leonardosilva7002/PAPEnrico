<?php
$pageTitle = 'Dashboard'; $active = 'index';
require __DIR__ . '/includes/header.php';
$n = fn($sql) => db()->query($sql)->fetchColumn();
$low = db()->query("SELECT p.id, p.nome, t.tamanho, t.stock FROM produto_tamanhos t JOIN produtos p ON p.id = t.produto_id WHERE t.stock <= 3 AND p.ativo = 1 ORDER BY t.stock, p.nome LIMIT 10")->fetchAll();
$meses = db()->query("SELECT DATE_FORMAT(criado_em,'%Y-%m') AS m, COUNT(*) AS n, SUM(total) AS t FROM encomendas WHERE estado <> 'cancelada' AND criado_em >= DATE_SUB(DATE_FORMAT(CURDATE(),'%Y-%m-01'), INTERVAL 5 MONTH) GROUP BY m")->fetchAll(PDO::FETCH_UNIQUE);
$serie = []; for ($i = 5; $i >= 0; $i--) { $k = date('Y-m', strtotime("first day of -$i month")); $serie[$k] = (float)($meses[$k]['t'] ?? 0); }
$maxV = max($serie) ?: 1;
$top = db()->query("SELECT i.nome_produto, SUM(i.quantidade) AS qtd, SUM(i.quantidade * i.preco) AS receita FROM encomenda_itens i JOIN encomendas e ON e.id = i.encomenda_id WHERE e.estado <> 'cancelada' GROUP BY i.nome_produto ORDER BY qtd DESC LIMIT 5")->fetchAll();
$recent = db()->query("SELECT e.id, e.total, e.estado, e.criado_em, u.nome FROM encomendas e JOIN utilizadores u ON u.id = e.utilizador_id ORDER BY e.criado_em DESC LIMIT 6")->fetchAll();
?>
<h1>Dashboard</h1><p class="sub">Resumo da loja</p>
<div class="stats">
  <div class="stat"><b><?= $n('SELECT COUNT(*) FROM produtos') ?></b><span>Produtos</span></div>
  <div class="stat"><b><?= $n("SELECT COUNT(*) FROM encomendas WHERE estado = 'pendente'") ?></b><span>Encomendas pendentes</span></div>
  <div class="stat"><b><?= $n('SELECT COUNT(*) FROM utilizadores') ?></b><span>Clientes</span></div>
  <div class="stat"><b><?= $n('SELECT COUNT(*) FROM mensagens WHERE lida = 0') ?></b><span><a href="<?= url('admin/mensagens.php') ?>">Mensagens novas</a></span></div>
  <div class="stat"><b><?= money($n("SELECT COALESCE(SUM(total),0) FROM encomendas WHERE estado <> 'cancelada'")) ?></b><span>Vendas</span></div>
</div>
<div class="panel"><h3>Vendas — últimos 6 meses</h3>
  <div class="bars"><?php foreach ($serie as $k => $v): ?><div class="bar" title="<?= money($v) ?>"><b><?= $v > 0 ? money($v) : '' ?></b><i style="height:<?= round($v / $maxV * 100) ?>%"></i><?= date('m/y', strtotime($k . '-01')) ?></div><?php endforeach; ?></div></div>
<div class="panel"><h3>Produtos mais vendidos</h3>
  <?php if ($top): ?><div class="table-wrap"><table><thead><tr><th>Produto</th><th>Unidades</th><th>Receita</th></tr></thead><tbody>
  <?php foreach ($top as $t): ?><tr><td><?= e($t['nome_produto']) ?></td><td><?= (int)$t['qtd'] ?></td><td><?= money($t['receita']) ?></td></tr><?php endforeach; ?>
  </tbody></table></div><?php else: ?><p style="color:var(--muted)">Ainda sem vendas.</p><?php endif; ?></div>
<div class="panel"><h3>Últimas encomendas</h3>
  <div class="table-wrap"><table><thead><tr><th>#</th><th>Cliente</th><th>Total</th><th>Estado</th><th>Data</th></tr></thead><tbody>
  <?php foreach ($recent as $r): ?><tr><td><a href="<?= url('admin/encomendas.php?id=' . $r['id']) ?>">#<?= $r['id'] ?></a></td><td><?= e($r['nome']) ?></td><td><?= money($r['total']) ?></td><td><span class="status <?= e($r['estado']) ?>"><?= e($r['estado']) ?></span></td><td><?= date('d/m/Y H:i', strtotime($r['criado_em'])) ?></td></tr>
  <?php endforeach; if (!$recent): ?><tr><td colspan="5" style="color:var(--muted)">Sem encomendas ainda.</td></tr><?php endif; ?></tbody></table></div></div>
<div class="panel"><h3>Stock baixo (≤ 3)</h3>
  <?php if ($low): ?><div class="table-wrap"><table><thead><tr><th>Produto</th><th>Tamanho</th><th>Stock</th><th></th></tr></thead><tbody>
  <?php foreach ($low as $l): ?><tr><td><?= e($l['nome']) ?></td><td><?= e($l['tamanho']) ?></td><td><?= $l['stock'] ?></td><td><a class="btn small ghost" href="<?= url('admin/produto_form.php?id=' . $l['id']) ?>">Editar</a></td></tr><?php endforeach; ?>
  </tbody></table></div><?php else: ?><p style="color:var(--muted)">Tudo com stock confortável.</p><?php endif; ?></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
