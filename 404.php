<?php
require_once __DIR__ . '/includes/functions.php';
http_response_code(404);
$pageTitle = 'Página não encontrada'; $active = '';
require __DIR__ . '/includes/header.php';
?>
<section style="min-height:100vh;display:grid;place-items:center;text-align:center;padding:140px 0 80px">
  <div class="container">
    <span class="eyebrow">Erro 404</span>
    <h1 class="err404">404</h1>
    <p style="color:var(--muted);margin:10px 0 34px">A página que procuras não existe ou foi movida.</p>
    <div style="display:flex;gap:14px;justify-content:center;flex-wrap:wrap">
      <a class="btn" href="<?= url('index.php') ?>">Voltar ao início</a>
      <a class="btn ghost" href="<?= url('loja.php') ?>">Ir à loja</a>
    </div>
  </div>
</section>
<?php require __DIR__ . '/includes/footer.php'; ?>
