<?php
require_once 'includes/functions.php';
require_login();
$user = current_user();
if (!$user) { unset($_SESSION['user_id']); redirect('login.php'); }
$pageTitle = 'A minha conta'; $active = 'conta';
require 'includes/header.php';

$s = db()->prepare('SELECT * FROM encomendas WHERE utilizador_id = ? ORDER BY criado_em DESC');
$s->execute([$user['id']]); $encs = $s->fetchAll();
$itSt = db()->prepare('SELECT * FROM encomenda_itens WHERE encomenda_id = ?');
$nova = (int)($_GET['nova'] ?? 0);
?>
<div class="page-top"><div class="container"><h1>Olá, <?= e(explode(' ', $user['nome'])[0]) ?></h1><p><?= e($user['email']) ?></p></div></div>
<section style="padding-top:40px"><div class="container">
  <?php conta_nav('conta'); ?>
  <?php if ($nova): ?>
    <div class="flash success" style="animation:none;margin-bottom:30px">✔ Encomenda #<?= $nova ?> registada com sucesso! Obrigado pela compra. <a href="<?= url('encomenda.php?id=' . $nova) ?>" style="text-decoration:underline">Ver fatura</a></div>
  <?php endif; ?>
  <div class="section-head"><h2 style="font-size:2rem">As minhas encomendas</h2></div>
  <?php if (!$encs): ?>
    <div class="empty">Ainda não fizeste nenhuma encomenda.<br><br><a href="<?= url('loja.php') ?>" class="btn">Ir à loja</a></div>
  <?php else: ?>
    <?php foreach ($encs as $en): $itSt->execute([$en['id']]); $its = $itSt->fetchAll(); ?>
    <div class="summary reveal" style="position:static;margin-bottom:20px">
      <div class="sum-line" style="flex-wrap:wrap;gap:10px;align-items:center">
        <strong>Encomenda #<?= $en['id'] ?></strong>
        <span><?= date('d/m/Y H:i', strtotime($en['criado_em'])) ?></span>
        <span class="status <?= e($en['estado']) ?>"><?= e($en['estado']) ?></span>
        <a class="btn small ghost" href="<?= url('encomenda.php?id=' . $en['id']) ?>">Detalhe / fatura</a>
      </div>
      <?php foreach ($its as $it): ?>
        <div class="sum-line"><span><?= e($it['nome_produto']) ?> (<?= e($it['tamanho']) ?>) ×<?= $it['quantidade'] ?></span><span><?= money($it['preco'] * $it['quantidade']) ?></span></div>
      <?php endforeach; ?>
      <div class="sum-line total"><span>Total</span><span><?= money($en['total']) ?></span></div>
      <p class="free-note" style="margin:10px 0 0"><?= e($en['morada']) ?>, <?= e($en['codigo_postal']) ?> <?= e($en['cidade']) ?> · <?= e($en['pagamento']) ?></p>
    </div>
    <?php endforeach; ?>
  <?php endif; ?>
</div></section>
<?php require 'includes/footer.php'; ?>
