<?php
$pageTitle = 'Loja'; $active = 'loja';
require 'includes/header.php';

$slug  = trim($_GET['categoria'] ?? '');
$q     = trim($_GET['q'] ?? '');
$ord   = $_GET['ordem'] ?? 'novo';
$orders = ['novo' => 'p.criado_em DESC', 'preco_asc' => 'p.preco ASC', 'preco_desc' => 'p.preco DESC', 'nome' => 'p.nome ASC'];
$orderSql = $orders[$ord] ?? $orders['novo'];

$where = ['1=1']; $params = [];
if ($slug !== '') { $where[] = 'c.slug = ?'; $params[] = $slug; }
if ($q !== '')    { $where[] = '(p.nome LIKE ? OR p.descricao LIKE ?)'; $params[] = "%$q%"; $params[] = "%$q%"; }

$st = db()->prepare(produtos_sql(implode(' AND ', $where), $orderSql));
$st->execute($params);
$produtos = $st->fetchAll();
$cats = db()->query('SELECT * FROM categorias ORDER BY nome')->fetchAll();
?>
<div class="page-top"><div class="container">
  <div class="crumbs"><a href="<?= url('index.php') ?>">Início</a> / Loja</div>
  <h1>Loja</h1><p><?= count($produtos) ?> produto(s) encontrado(s)</p>
</div></div>

<section style="padding-top:40px"><div class="container">
  <div class="toolbar">
    <div class="pills">
      <a class="pill <?= $slug === '' ? 'active' : '' ?>" href="<?= url('loja.php') ?>">Todos</a>
      <?php foreach ($cats as $c): ?>
        <a class="pill <?= $slug === $c['slug'] ? 'active' : '' ?>" href="<?= url('loja.php?categoria=' . urlencode($c['slug'])) ?>"><?= e($c['nome']) ?></a>
      <?php endforeach; ?>
    </div>
    <form class="filters" method="get">
      <?php if ($slug !== ''): ?><input type="hidden" name="categoria" value="<?= e($slug) ?>"><?php endif; ?>
      <input type="search" name="q" placeholder="Pesquisar..." value="<?= e($q) ?>">
      <select name="ordem" onchange="this.form.submit()">
        <option value="novo" <?= $ord === 'novo' ? 'selected' : '' ?>>Mais recentes</option>
        <option value="preco_asc" <?= $ord === 'preco_asc' ? 'selected' : '' ?>>Preço: baixo → alto</option>
        <option value="preco_desc" <?= $ord === 'preco_desc' ? 'selected' : '' ?>>Preço: alto → baixo</option>
        <option value="nome" <?= $ord === 'nome' ? 'selected' : '' ?>>Nome A–Z</option>
      </select>
    </form>
  </div>
  <?php if ($produtos): ?>
    <div class="grid"><?php foreach ($produtos as $i => $p): $delay = ($i % 4) * .08; include 'includes/card.php'; endforeach; ?></div>
  <?php else: ?>
    <div class="empty">Nenhum produto encontrado. <a href="<?= url('loja.php') ?>" style="text-decoration:underline">Limpar filtros</a></div>
  <?php endif; ?>
</div></section>
<?php require 'includes/footer.php'; ?>
