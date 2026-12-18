<?php
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $acao0 = $_POST['acao'] ?? '';
    if ($acao0 === 'cupao') {
        $sub0 = cart_subtotal(cart_items());
        [$c, $err] = cupao_validar($_POST['codigo'] ?? '', $sub0);
        if ($c) { $_SESSION['cupao'] = $c['codigo']; flash('success', 'Cupão ' . $c['codigo'] . ' aplicado!'); }
        else flash('error', $err);
        redirect('carrinho.php');
    }
    if ($acao0 === 'remover_cupao') { unset($_SESSION['cupao']); redirect('carrinho.php'); }
    $key = $_POST['key'] ?? '';
    if (isset($_SESSION['cart'][$key])) {
        if (($_POST['acao'] ?? '') === 'remover') {
            unset($_SESSION['cart'][$key]);
        } elseif (($_POST['acao'] ?? '') === 'qty') {
            [$pid, $size] = explode('|', $key, 2);
            $s = db()->prepare('SELECT stock FROM produto_tamanhos WHERE produto_id = ? AND tamanho = ?');
            $s->execute([(int)$pid, $size]);
            $stock = (int)$s->fetchColumn();
            $q = max(1, (int)($_POST['qty'] ?? 1));
            if ($q > $stock) { $q = $stock; flash('error', "Só existem $stock unidades disponíveis."); }
            if ($q < 1) unset($_SESSION['cart'][$key]); else $_SESSION['cart'][$key] = $q;
        }
    }
    redirect('carrinho.php');
}

$pageTitle = 'Carrinho';
require 'includes/header.php';
$items = cart_items();
$t = cart_totals($items); $sub = $t['sub']; $ship = $t['ship']; $total = $t['total'];
?>
<div class="page-top"><div class="container"><h1>Carrinho</h1><p><?= cart_count() ?> artigo(s)</p></div></div>
<div class="container">
<?php if (!$items): ?>
  <div class="empty" style="margin:60px 0">O teu carrinho está vazio.<br><br><a class="btn" href="<?= url('loja.php') ?>">Ir às compras</a></div>
<?php else: ?>
  <div class="cart-layout">
    <div>
      <?php foreach ($items as $i => $it): ?>
      <div class="cart-row" style="animation-delay:<?= $i * .08 ?>s">
        <a class="ci" href="<?= url('produto.php?id=' . $it['id']) ?>">
          <?php if ($it['imagem']): ?><img src="<?= e(img_url($it['imagem'])) ?>" alt=""><?php else: ?><div class="ph" style="font-size:1.2rem"><?= e(mb_strtoupper(mb_substr($it['nome'], 0, 2))) ?></div><?php endif; ?>
        </a>
        <div>
          <h3><?= e($it['nome']) ?></h3>
          <small>Tamanho: <?= e($it['tamanho']) ?> · <?= money($it['preco']) ?></small>
          <form method="post" style="margin-top:10px"><?= csrf_field() ?>
            <input type="hidden" name="acao" value="qty"><input type="hidden" name="key" value="<?= e($it['key']) ?>">
            <div class="qty" style="display:inline-flex"><input class="qty-auto" type="number" name="qty" value="<?= $it['qty'] ?>" min="1" max="<?= $it['stock'] ?>" style="width:70px;min-height:40px"></div>
          </form>
        </div>
        <div class="right">
          <strong><?= money($it['subtotal']) ?></strong>
          <form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="remover"><input type="hidden" name="key" value="<?= e($it['key']) ?>"><button class="link-btn">Remover</button></form>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <aside class="summary reveal">
      <h3>Resumo</h3>
      <div class="sum-line"><span>Subtotal</span><span><?= money($sub) ?></span></div>
      <?php if ($t['cupao']): ?>
        <div class="sum-line"><span>Cupão <?= e($t['cupao']['codigo']) ?></span><span>− <?= money($t['desc']) ?></span></div>
      <?php endif; ?>
      <div class="sum-line"><span>Envio</span><span><?= $ship > 0 ? money($ship) : 'Grátis' ?></span></div>
      <?php if ($ship > 0): ?><div class="free-note">Faltam <?= money(PORTES_GRATIS_ACIMA - $sub) ?> para envio grátis.</div><?php endif; ?>
      <div class="sum-line total"><span>Total</span><span><?= money($total) ?></span></div>
      <br>
      <?php if ($t['cupao']): ?>
        <form method="post" style="margin-bottom:16px"><?= csrf_field() ?><input type="hidden" name="acao" value="remover_cupao"><button class="link-btn">Remover cupão</button></form>
      <?php else: ?>
        <form method="post" class="inline-form" style="margin-bottom:16px;flex-wrap:nowrap"><?= csrf_field() ?><input type="hidden" name="acao" value="cupao">
          <div class="field" style="margin:0;flex:1"><input name="codigo" placeholder="Código de cupão" style="padding:11px 14px"></div><button class="btn small ghost">Aplicar</button></form>
      <?php endif; ?>
      <a href="<?= url('checkout.php') ?>" class="btn block"><?= user_id() ? 'Finalizar encomenda' : 'Entrar e finalizar' ?></a>
      <?php if (!user_id()): ?><p class="free-note" style="text-align:center;margin-top:14px">Precisas de ter conta para encomendar.</p><?php endif; ?>
    </aside>
  </div>
<?php endif; ?>
</div>
<?php require 'includes/footer.php'; ?>
