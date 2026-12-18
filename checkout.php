<?php
require_once 'includes/functions.php';
require_login();                      // <- encomendar exige login
$user  = current_user();
if (!$user) { unset($_SESSION['user_id']); redirect('login.php'); }
$items = cart_items();
if (!$items) { flash('info', 'O carrinho está vazio.'); redirect('loja.php'); }
$t = cart_totals($items); $sub = $t['sub']; $ship = $t['ship']; $total = $t['total'];
$mor = db()->prepare('SELECT * FROM moradas WHERE utilizador_id = ? ORDER BY principal DESC, id'); $mor->execute([$user['id']]); $moradas = $mor->fetchAll();

$v = ['nome' => $user['nome'], 'telefone' => $user['telefone'] ?? '', 'morada' => '', 'cp' => '', 'cidade' => '', 'pagamento' => 'mbway'];
if ($moradas) { $m0 = $moradas[0]; $v = ['nome' => $m0['nome'], 'telefone' => $m0['telefone'], 'morada' => $m0['morada'], 'cp' => $m0['codigo_postal'], 'cidade' => $m0['cidade'], 'pagamento' => 'mbway']; }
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
            // revalida o cupão dentro da transação (limite de utilizações)
            $codCupao = null; $desc = 0.0;
            if ($t['cupao']) {
                $pdo->prepare('SELECT id FROM cupoes WHERE id = ? FOR UPDATE')->execute([$t['cupao']['id']]);
                [$cp, $errC] = cupao_validar($t['cupao']['codigo'], $sub);
                if (!$cp) throw new RuntimeException($errC);
                $codCupao = $cp['codigo']; $desc = cupao_desconto($cp, $sub);
                $pdo->prepare('UPDATE cupoes SET usos = usos + 1 WHERE id = ?')->execute([$cp['id']]);
            }
            $total = $sub - $desc + $ship;
            $pdo->prepare('INSERT INTO encomendas (utilizador_id, nome, telefone, morada, codigo_postal, cidade, pagamento, subtotal, portes, desconto, cupao, total) VALUES (?,?,?,?,?,?,?,?,?,?,?,?)')
                ->execute([$user['id'], $v['nome'], $v['telefone'], $v['morada'], $v['cp'], $v['cidade'], $metodos[$v['pagamento']], $sub, $ship, $desc, $codCupao, $total]);
            $eid = (int)$pdo->lastInsertId();
            $ins = $pdo->prepare('INSERT INTO encomenda_itens (encomenda_id, produto_id, nome_produto, tamanho, quantidade, preco) VALUES (?,?,?,?,?,?)');
            $upd = $pdo->prepare('UPDATE produto_tamanhos SET stock = stock - ? WHERE produto_id = ? AND tamanho = ?');
            foreach ($items as $it) {
                $ins->execute([$eid, $it['id'], $it['nome'], $it['tamanho'], $it['qty'], $it['preco']]);
                $upd->execute([$it['qty'], $it['id'], $it['tamanho']]);     // atualiza o stock automaticamente
            }
            $pdo->commit();
            unset($_SESSION['cart'], $_SESSION['cupao']);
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
    <?php if ($moradas): ?>
    <div class="field"><label>Usar morada guardada</label>
      <select id="morSel"><option value="">— Preencher manualmente —</option>
      <?php foreach ($moradas as $m): ?><option <?= $m === $moradas[0] ? 'selected' : '' ?> data-nome="<?= e($m['nome']) ?>" data-tel="<?= e($m['telefone']) ?>" data-mor="<?= e($m['morada']) ?>" data-cp="<?= e($m['codigo_postal']) ?>" data-cid="<?= e($m['cidade']) ?>"><?= e($m['etiqueta']) ?> · <?= e($m['morada']) ?></option><?php endforeach; ?>
      </select></div>
    <?php else: ?><p class="free-note" style="margin-top:-8px">Dica: guarda moradas em <a href="<?= url('moradas.php') ?>" style="text-decoration:underline">As minhas moradas</a>.</p><?php endif; ?>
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
    <?php if ($t['cupao']): ?><div class="sum-line"><span>Cupão <?= e($t['cupao']['codigo']) ?></span><span>− <?= money($t['desc']) ?></span></div><?php endif; ?>
    <div class="sum-line" style="margin-top:10px"><span>Envio</span><span><?= $ship > 0 ? money($ship) : 'Grátis' ?></span></div>
    <div class="sum-line total"><span>Total</span><span><?= money($total) ?></span></div><br>
    <button class="btn block">Confirmar encomenda</button>
  </aside>
</form>
</div>
<script>
const sel = document.getElementById('morSel');
sel?.addEventListener('change', () => {
  const o = sel.selectedOptions[0]; if (!o.dataset.nome) return;
  const f = (n, v) => document.querySelector('[name=' + n + ']').value = v;
  f('nome', o.dataset.nome); f('telefone', o.dataset.tel); f('morada', o.dataset.mor); f('cp', o.dataset.cp); f('cidade', o.dataset.cid);
});
</script>
<?php require 'includes/footer.php'; ?>
