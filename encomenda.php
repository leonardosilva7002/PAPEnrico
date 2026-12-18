<?php
require_once 'includes/functions.php';
require_login();
$id = (int)($_GET['id'] ?? 0);
$s = db()->prepare('SELECT e.*, u.email FROM encomendas e JOIN utilizadores u ON u.id = e.utilizador_id WHERE e.id = ? AND e.utilizador_id = ?');
$s->execute([$id, user_id()]);
$en = $s->fetch();
if (!$en) { http_response_code(404); require '404.php'; exit; }
$its = db()->prepare('SELECT * FROM encomenda_itens WHERE encomenda_id = ?'); $its->execute([$id]); $its = $its->fetchAll();

// encomendas antigas não têm subtotal/portes guardados: reconstrói a partir dos artigos
$sub = $en['subtotal'] !== null ? (float)$en['subtotal'] : array_sum(array_map(fn($i) => $i['preco'] * $i['quantidade'], $its));
$desc = (float)$en['desconto'];
$portes = $en['portes'] !== null ? (float)$en['portes'] : max(0, (float)$en['total'] - $sub + $desc);

$pageTitle = 'Encomenda #' . $id; $active = 'conta';
require 'includes/header.php';
?>
<div class="page-top no-print"><div class="container"><div class="crumbs"><a href="<?= url('conta.php') ?>">Conta</a> / Encomenda</div><h1>Encomenda #<?= $id ?></h1></div></div>
<section style="padding-top:40px"><div class="container" style="max-width:860px">
  <div class="summary fatura" style="position:static">
    <div class="sum-line" style="flex-wrap:wrap;gap:10px;align-items:center">
      <div><h3 style="margin:0"><?= e(SITE_NAME) ?></h3><small style="color:var(--muted)"><?= e(LOJA_MORADA) ?> · <?= e(LOJA_EMAIL) ?></small></div>
      <div style="text-align:right"><strong>Fatura / Recibo #<?= str_pad($id, 5, '0', STR_PAD_LEFT) ?></strong><br><small style="color:var(--muted)"><?= date('d/m/Y H:i', strtotime($en['criado_em'])) ?></small></div>
    </div>
    <div class="row2" style="margin:22px 0">
      <div><span class="label">Entrega</span><?= e($en['nome']) ?><br><?= e($en['morada']) ?><br><?= e($en['codigo_postal']) ?> <?= e($en['cidade']) ?><br><?= e($en['telefone']) ?></div>
      <div><span class="label">Estado e pagamento</span><span class="status <?= e($en['estado']) ?>"><?= e($en['estado']) ?></span><br><br><?= e($en['pagamento']) ?></div>
    </div>
    <div class="table-wrap"><table><thead><tr><th>Artigo</th><th>Tam.</th><th>Qtd</th><th>Preço</th><th>Subtotal</th></tr></thead><tbody>
      <?php foreach ($its as $it): ?><tr><td><?= e($it['nome_produto']) ?></td><td><?= e($it['tamanho']) ?></td><td><?= $it['quantidade'] ?></td><td><?= money($it['preco']) ?></td><td><?= money($it['preco'] * $it['quantidade']) ?></td></tr><?php endforeach; ?>
    </tbody></table></div>
    <div style="margin-top:18px">
      <div class="sum-line"><span>Subtotal</span><span><?= money($sub) ?></span></div>
      <?php if ($desc > 0): ?><div class="sum-line"><span>Cupão <?= e($en['cupao'] ?? '') ?></span><span>− <?= money($desc) ?></span></div><?php endif; ?>
      <div class="sum-line"><span>Envio</span><span><?= $portes > 0 ? money($portes) : 'Grátis' ?></span></div>
      <div class="sum-line total"><span>Total</span><span><?= money($en['total']) ?></span></div>
    </div>
    <p class="free-note">Documento de projeto escolar, sem valor fiscal.</p>
  </div>
  <div class="no-print" style="display:flex;gap:12px;margin-top:24px;flex-wrap:wrap">
    <button class="btn" onclick="window.print()">Imprimir / guardar PDF</button>
    <a class="btn ghost" href="<?= url('conta.php') ?>">← Voltar</a>
    <a class="btn ghost" href="<?= url('trocas.php') ?>">Trocas e devoluções</a>
  </div>
</div></section>
<?php require 'includes/footer.php'; ?>
