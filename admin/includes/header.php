<?php
require_once __DIR__ . '/../../includes/functions.php';
require_admin();                                  // protege TODAS as páginas do gestor
$adm = db()->prepare('SELECT nome FROM admins WHERE id = ?'); $adm->execute([admin_id()]); $admNome = $adm->fetchColumn();
$active = $active ?? '';
$naoLidas = (int)db()->query('SELECT COUNT(*) FROM mensagens WHERE lida = 0')->fetchColumn();
?>
<!DOCTYPE html>
<html lang="pt"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="robots" content="noindex,nofollow">
<title>Gestor · <?= e($pageTitle ?? '') ?> | <?= e(SITE_NAME) ?></title>
<link rel="icon" type="image/png" href="<?= url('assets/favicon/favicon.png') ?>">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
<link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>">
</head>
<body class="admin">
<aside class="side">
  <a class="logo" href="<?= url('admin/index.php') ?>"><?= e(SITE_NAME) ?></a>
  <small>Gestor</small>
  <?php foreach (['index' => 'Dashboard', 'produtos' => 'Produtos', 'categorias' => 'Categorias', 'encomendas' => 'Encomendas', 'cupoes' => 'Cupões', 'utilizadores' => 'Utilizadores', 'mensagens' => 'Mensagens', 'blog' => 'Blog', 'conta' => 'Password'] as $k => $l): ?>
    <a class="nav-i <?= $active === $k ? 'active' : '' ?>" href="<?= url("admin/$k.php") ?>"><?= $l ?><?php if ($k === 'mensagens' && $naoLidas): ?><span class="n"><?= $naoLidas ?></span><?php endif; ?></a>
  <?php endforeach; ?>
  <div class="bottom">
    <a class="nav-i" href="<?= url('index.php') ?>" target="_blank">Ver site ↗</a>
    <a class="nav-i" href="<?= url('admin/logout.php') ?>">Sair (<?= e($admNome) ?>)</a>
  </div>
</aside>
<?php $fl = get_flash(); if ($fl): ?><div class="flashes"><?php foreach ($fl as $f): ?><div class="flash <?= e($f['t']) ?>"><?= e($f['m']) ?></div><?php endforeach; ?></div><?php endif; ?>
<main class="content">
