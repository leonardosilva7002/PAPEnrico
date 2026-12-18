<?php
$pageTitle = 'Novidades'; $active = 'blog';
require 'includes/header.php';
$posts = db()->query('SELECT titulo, slug, resumo, criado_em FROM posts WHERE publicado = 1 ORDER BY criado_em DESC')->fetchAll();
?>
<div class="page-top"><div class="container"><span class="eyebrow">Blog</span><h1>Novidades</h1><p>Drops, guias e bastidores da marca.</p></div></div>
<section style="padding-top:50px"><div class="container">
  <?php if (!$posts): ?><div class="empty">Ainda não há artigos.</div><?php else: ?>
  <div class="cats">
    <?php foreach ($posts as $i => $p): ?>
      <a class="cat reveal" data-delay="<?= ($i % 3) * .1 ?>" href="<?= url('post.php?slug=' . urlencode($p['slug'])) ?>">
        <small><?= date('d/m/Y', strtotime($p['criado_em'])) ?></small>
        <h3 style="margin-top:8px"><?= e($p['titulo']) ?></h3>
        <p style="color:var(--muted);font-size:.92rem"><?= e($p['resumo']) ?></p>
        <span class="arrow">→</span>
      </a>
    <?php endforeach; ?>
  </div>
  <?php endif; ?>
</div></section>
<?php require 'includes/footer.php'; ?>
