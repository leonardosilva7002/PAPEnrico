<?php
require_once 'includes/functions.php';
$id = (int)($_GET['id'] ?? 0);
$st = db()->prepare(produtos_sql('p.id = ?'));
$st->execute([$id]);
$p = $st->fetch();
if (!$p) { http_response_code(404); flash('error', 'Produto não encontrado.'); redirect('loja.php'); }

$imgs = db()->prepare('SELECT ficheiro FROM produto_imagens WHERE produto_id = ? ORDER BY principal DESC, id ASC');
$imgs->execute([$id]); $imgs = $imgs->fetchAll(PDO::FETCH_COLUMN);

$ts = db()->prepare("SELECT tamanho, stock FROM produto_tamanhos WHERE produto_id = ? ORDER BY FIELD(tamanho,'XS','S','M','L','XL','XXL','Único'), tamanho");
$ts->execute([$id]); $tamanhos = $ts->fetchAll();

$pageTitle = $p['nome']; $active = 'loja';
require 'includes/header.php';

$rel = db()->prepare(produtos_sql('p.id <> ? AND p.categoria_id <=> ?', 'RAND()', 'LIMIT 4'));
$rel->execute([$id, $p['categoria_id']]); $rel = $rel->fetchAll();
?>
<div class="container product">
  <div class="gallery reveal left">
    <div class="thumbs">
      <?php foreach ($imgs as $i => $f): ?>
        <button type="button" class="<?= $i === 0 ? 'active' : '' ?>" data-src="<?= e(img_url($f)) ?>"><img src="<?= e(img_url($f)) ?>" alt=""></button>
      <?php endforeach; ?>
    </div>
    <div class="main-img">
      <?php if ($imgs): ?><img id="mainImg" src="<?= e(img_url($imgs[0])) ?>" alt="<?= e($p['nome']) ?>">
      <?php else: ?><div class="ph"><?= e(mb_strtoupper(mb_substr($p['nome'], 0, 2))) ?></div><?php endif; ?>
    </div>
  </div>

  <div class="p-info reveal" data-delay=".15">
    <div class="crumbs"><a href="<?= url('loja.php') ?>">Loja</a> / <?= e($p['categoria'] ?? 'Produto') ?></div>
    <h1><?= e($p['nome']) ?></h1>
    <div class="p-price"><?= money($p['preco']) ?></div>
    <p class="p-desc"><?= nl2br(e($p['descricao'])) ?></p>

    <form id="buyForm" action="<?= url('api/carrinho.php') ?>" method="post">
      <?= csrf_field() ?>
      <input type="hidden" name="produto_id" value="<?= $id ?>">
      <span class="label">Tamanho</span>
      <div class="sizes">
        <?php foreach ($tamanhos as $t): ?>
          <input type="radio" name="tamanho" id="t_<?= e($t['tamanho']) ?>" value="<?= e($t['tamanho']) ?>" data-stock="<?= (int)$t['stock'] ?>" <?= $t['stock'] < 1 ? 'disabled' : '' ?>>
          <label for="t_<?= e($t['tamanho']) ?>"><?= e($t['tamanho']) ?></label>
        <?php endforeach; ?>
      </div>
      <div class="stock-note" id="stockNote"></div>
      <div class="buy-row">
        <div class="qty">
          <button type="button" id="minus">−</button>
          <input type="number" name="qty" id="qty" value="1" min="1" max="99" readonly>
          <button type="button" id="plus">+</button>
        </div>
        <button type="submit" class="btn" <?= $p['stock_total'] < 1 ? 'disabled' : '' ?>><?= $p['stock_total'] < 1 ? 'Esgotado' : 'Adicionar ao carrinho' ?></button>
      </div>
    </form>
    <?php $isFav = in_array($id, favorito_ids(), true); ?>
    <form method="post" action="<?= url('favoritos.php') ?>" style="margin-top:14px"><?= csrf_field() ?>
      <input type="hidden" name="produto_id" value="<?= $id ?>"><input type="hidden" name="voltar" value="<?= e($_SERVER['REQUEST_URI']) ?>">
      <button class="btn ghost block"><?= $isFav ? '♥ Nos favoritos (remover)' : '♡ Adicionar aos favoritos' ?></button>
    </form>
    <p class="free-note" style="margin-top:18px">Portes grátis acima de <?= money(PORTES_GRATIS_ACIMA) ?> · <a href="<?= url('trocas.php') ?>" style="text-decoration:underline">Trocas e devoluções em 30 dias</a></p>
  </div>
</div>

<?php if ($rel): ?>
<section style="padding-top:0"><div class="container">
  <div class="section-head reveal"><div><span class="eyebrow">Também vais gostar</span><h2>Relacionados</h2></div></div>
  <div class="grid"><?php foreach ($rel as $i => $p): $delay = $i * .1; include 'includes/card.php'; endforeach; ?></div>
</div></section>
<?php endif; ?>
<?php require 'includes/footer.php'; ?>
