<?php
require_once __DIR__ . '/functions.php';
$pageTitle = $pageTitle ?? 'Início';
$active    = $active ?? '';
$count     = cart_count();
?>
<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title><?= e($pageTitle) ?> | <?= e(SITE_NAME) ?></title>
<!-- FAVICON: coloca a tua imagem em assets/favicon/favicon.png -->
<link rel="icon" type="image/png" href="<?= url('assets/favicon/favicon.png') ?>">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
</head>
<body>
<header class="header">
  <div class="container nav">
    <a href="<?= url('index.php') ?>" class="logo"><?= e(SITE_NAME) ?></a>
    <nav class="menu">
      <a class="link <?= $active === 'home' ? 'active' : '' ?>" href="<?= url('index.php') ?>">Início</a>
      <a class="link <?= $active === 'loja' ? 'active' : '' ?>" href="<?= url('loja.php') ?>">Loja</a>
      <a class="link <?= $active === 'blog' ? 'active' : '' ?>" href="<?= url('blog.php') ?>">Novidades</a>
      <a class="link <?= $active === 'sobre' ? 'active' : '' ?>" href="<?= url('sobre.php') ?>">Sobre</a>
      <a class="link <?= $active === 'contactos' ? 'active' : '' ?>" href="<?= url('contactos.php') ?>">Contactos</a>
      <?php if (user_id()): ?>
        <a class="link <?= $active === 'conta' ? 'active' : '' ?>" href="<?= url('conta.php') ?>">Conta</a>
        <a class="link" href="<?= url('logout.php') ?>">Sair</a>
      <?php else: ?>
        <a class="link <?= $active === 'login' ? 'active' : '' ?>" href="<?= url('login.php') ?>">Entrar</a>
      <?php endif; ?>
    </nav>
    <div class="icons">
      <a href="<?= url('favoritos.php') ?>" class="cart-link" aria-label="Favoritos" title="Favoritos">
        <svg viewBox="0 0 24 24"><path d="M12 20s-7-4.4-7-10a4 4 0 017-2.6A4 4 0 0119 10c0 5.6-7 10-7 10z"/></svg>
      </a>
      <a href="<?= url('carrinho.php') ?>" class="cart-link" aria-label="Carrinho">
        <svg viewBox="0 0 24 24"><path d="M6 7h12l-1 13H7L6 7zM9 7a3 3 0 016 0"/></svg>
        <?php if ($count > 0): ?><span class="badge"><?= $count ?></span><?php endif; ?>
      </a>
      <button class="burger" aria-label="Menu"><svg viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></svg></button>
    </div>
  </div>
</header>
<?php $fl = get_flash(); if ($fl): ?>
<div class="flashes"><?php foreach ($fl as $f): ?><div class="flash <?= e($f['t']) ?>"><?= e($f['m']) ?></div><?php endforeach; ?></div>
<?php endif; ?>
<main>
