<?php /* espera $p com: id, nome, preco, imagem, categoria, stock_total */ ?>
<a class="card reveal" data-delay="<?= e($delay ?? 0) ?>" href="<?= url('produto.php?id=' . (int)$p['id']) ?>">
  <div class="thumb">
    <?php if ((int)$p['stock_total'] <= 0): ?><span class="tag-esgotado">Esgotado</span><?php endif; ?>
    <?php if ($p['imagem']): ?>
      <img src="<?= e(img_url($p['imagem'])) ?>" alt="<?= e($p['nome']) ?>" loading="lazy">
    <?php else: ?>
      <div class="ph"><?= e(mb_strtoupper(mb_substr($p['nome'], 0, 2))) ?></div>
    <?php endif; ?>
    <span class="view">Ver produto</span>
  </div>
  <div class="info">
    <div>
      <h3><?= e($p['nome']) ?></h3>
      <span class="cat-name"><?= e($p['categoria'] ?? '') ?></span>
    </div>
    <span class="price"><?= money($p['preco']) ?></span>
  </div>
</a>
