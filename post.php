<?php
require_once 'includes/functions.php';
$s = db()->prepare('SELECT * FROM posts WHERE slug = ? AND publicado = 1'); $s->execute([$_GET['slug'] ?? '']);
$p = $s->fetch();
if (!$p) { http_response_code(404); require '404.php'; exit; }
$pageTitle = $p['titulo']; $active = 'blog';
require 'includes/header.php';
?>
<div class="page-top"><div class="container"><div class="crumbs"><a href="<?= url('blog.php') ?>">Novidades</a> / Artigo</div><h1 style="font-size:clamp(2rem,5vw,3.4rem)"><?= e($p['titulo']) ?></h1><p><?= date('d/m/Y', strtotime($p['criado_em'])) ?></p></div></div>
<section style="padding-top:50px"><div class="container prose-wrap">
  <div class="prose"><?= nl2br(e($p['conteudo'])) ?></div>
  <p style="margin-top:40px"><a class="btn ghost" href="<?= url('blog.php') ?>">← Todas as novidades</a></p>
</div></section>
<?php require 'includes/footer.php'; ?>
