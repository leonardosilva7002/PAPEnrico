<?php
require_once 'includes/functions.php';
require_login();                      // <- encomendar exige login
$user  = current_user();
if (!$user) { unset($_SESSION['user_id']); redirect('login.php'); }
$items = cart_items();
if (!$items) { flash('info', 'O carrinho está vazio.'); redirect('loja.php'); }
$sub = cart_subtotal($items); $ship = cart_shipping($sub); $total = $sub + $ship;

$v = ['nome' => $user['nome'], 'telefone' => $user['telefone'] ?? '', 'morada' => '', 'cp' => '', 'cidade' => '', 'pagamento' => 'mbway'];
$erros = [];
$metodos = ['mbway' => 'MB Way', 'multibanco' => 'Multibanco (referência)', 'entrega' => 'Pagamento na entrega'];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach (['nome','telefone','morada','cp','cidade','pagamento'] as $k) $v[$k] = trim($_POST[$k] ?? '');
    if (mb_strlen($v['nome']) < 2) $erros[] = 'Indica o nome.';
    if (!preg_match('/^\+?[0-9 ]{9,15}$/', $v['telefone'])) $erros[] = 'Telefone inválido.';
    if (mb_strlen($v['morada']) < 5) $erros[] = 'Indica a morada.';
    if (!preg_match('/^\d{4}-\d{3}$/', $v['cp'])) $erros[] = 'Código postal inválido (formato 0000-000).';
    if (mb_strlen($v['cidade']) < 2) $erros[] = 'Indica a cidade.';
    if (!isset($metodos[$v['pagamento']])) $erros[] = 'Escolhe um método de pagamento.';

    if (!$erros) {
        $pdo = db();
        try {
            $pdo->beginTransaction();
            foreach ($items as $it) {            // verifica e bloqueia stock
                $s = $pdo->prepare('SELECT stock FROM produto_tamanhos WHERE produto_id = ? AND tamanho = ? FOR UPDATE');
                $s->execute([$it['id'], $it['tamanho']]);
                if ((int)$s->fetchColumn() < $it['qty']) throw new RuntimeException("Stock insuficiente para {$it['nome']} ({$it['tamanho']}).");
            }
            $pdo->prepare('INSERT INTO encomendas (utilizador_id, nome, telefone, morada, codigo_postal, cidade, pagamento, total) VALUES (?,?,?,?,?,?,?,?)')
                ->execute([$user['id'], $v['nome'], $v['telefone'], $v['morada'], $v['cp'], $v['cidade'], $metodos[$v['pagamento']], $total]);
            $eid = (int)$pdo->lastInsertId();
            $ins = $pdo->prepare('INSERT INTO encomenda_itens (encomenda_id, produto_id, nome_produto, tamanho, quantidade, preco) VALUES (?,?,?,?,?,?)');
            $upd = $pdo->prepare('UPDATE produto_tamanhos SET stock = stock - ? WHERE produto_id = ? AND tamanho = ?');
            foreach ($items as $it) {
                $ins->execute([$eid, $it['id'], $it['nome'], $it['tamanho'], $it['qty'], $it['preco']]);
                $upd->execute([$it['qty'], $it['id'], $it['tamanho']]);     // atualiza o stock automaticamente
            }
            $pdo->commit();
            unset($_SESSION['cart']);
            redirect('conta.php?nova=' . $eid);
        } catch (RuntimeException $ex) {
            $pdo->rollBack();
            $erros[] = $ex->getMessage();
        }
    }
}
$pageTitle = 'Finalizar encomenda';
require 'includes/header.php';
?>
<div class="page-top"><div class="container"><h1>Finalizar encomenda</h1></div></div>
<div class="container">
<form method="post" class="cart-layout"><?= csrf_field() ?>
  <div>
    <?php foreach ($erros as $er): ?><div class="flash error" style="animation:none;margin-bottom:10px"><?= e($er) ?></div><?php endforeach; ?>
    <h3 style="margin-bottom:20px">Dados de entrega</h3>
    <div class="row2">
      <div class="field"><label>Nome</label><input name="nome" required value="<?= e($v['nome']) ?>"></div>
      <div class="field"><label>Telefone</label><input name="telefone" required value="<?= e($v['telefone']) ?>"></div>
    </div>
    <div class="field"><label>Morada</label><input name="morada" required value="<?= e($v['morada']) ?>"></div>
    <div class="row2">
      <div class="field"><label>Código postal</label><input name="cp" placeholder="0000-000" required value="<?= e($v['cp']) ?>"></div>
      <div class="field"><label>Cidade</label><input name="cidade" required value="<?= e($v['cidade']) ?>"></div>
    </div>
    <h3 style="margin:30px 0 16px">Pagamento</h3>
    <div class="radio-cards">
      <?php foreach ($metodos as $k => $nome): ?>
        <label><input type="radio" name="pagamento" value="<?= $k ?>" <?= $v['pagamento'] === $k ? 'checked' : '' ?>><span><?= e($nome) ?></span></label>
      <?php endforeach; ?>
    </div>
    <p class="free-note">Projeto escolar: o pagamento é simulado, nenhum valor real é cobrado.</p>
  </div>
  <aside class="summary">
    <h3>A tua encomenda</h3>
    <?php foreach ($items as $it): ?>
      <div class="sum-line"><span><?= e($it['nome']) ?> (<?= e($it['tamanho']) ?>) ×<?= $it['qty'] ?></span><span><?= money($it['subtotal']) ?></span></div>
    <?php endforeach; ?>
    <div class="sum-line" style="margin-top:10px"><span>Envio</span><span><?= $ship > 0 ? money($ship) : 'Grátis' ?></span></div>
    <div class="sum-line total"><span>Total</span><span><?= money($total) ?></span></div><br>
    <button class="btn block">Confirmar encomenda</button>
  </aside>
</form>
</div>
<?php require 'includes/footer.php'; ?>
