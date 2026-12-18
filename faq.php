<?php
$pageTitle = 'Perguntas frequentes'; $active = 'faq';
require 'includes/header.php';
$faq = [
  'Encomendas e pagamento' => [
    ['Preciso de conta para comprar?', 'Podes navegar e usar o carrinho sem conta, mas para finalizar a encomenda precisas de ter conta. Assim podes acompanhar o estado e consultar a fatura.'],
    ['Que métodos de pagamento aceitam?', 'MB Way, Multibanco (referência) e pagamento na entrega. Neste projeto escolar o pagamento é simulado.'],
    ['Como uso um cupão de desconto?', 'No carrinho, escreve o código no campo "Código de cupão" e carrega em Aplicar. O desconto aparece no resumo.'],
    ['Posso alterar ou cancelar uma encomenda?', 'Enquanto o estado for "pendente" ou "paga", contacta-nos e tratamos disso. Depois de enviada já não é possível cancelar, mas podes devolver.'],
  ],
  'Envios' => [
    ['Quanto custa o envio?', 'Os portes são ' . money(PORTES) . '. Em compras acima de ' . money(PORTES_GRATIS_ACIMA) . ' o envio é grátis.'],
    ['Quanto tempo demora a entrega?', 'Entre 2 a 5 dias úteis em Portugal continental, depois de a encomenda passar a "enviada".'],
    ['Como sei em que estado está a minha encomenda?', 'Na tua conta, em "Encomendas", vês o estado atual de cada pedido: pendente, paga, enviada, concluída ou cancelada.'],
  ],
  'Tamanhos e produtos' => [
    ['As peças são oversized?', 'A maioria tem corte largo. Se preferires um ajuste mais regular, escolhe um tamanho abaixo do habitual.'],
    ['O stock que vejo é real?', 'Sim. O stock é controlado por tamanho e atualiza automaticamente a cada compra.'],
  ],
  'Trocas e devoluções' => [
    ['Posso devolver uma peça?', 'Sim, tens 14 dias para exercer o direito de livre resolução e 30 dias para pedir troca de tamanho. Vê a <a href="' . url('trocas.php') . '" style="text-decoration:underline">política completa</a>.'],
    ['Quem paga os portes da devolução?', 'Em trocas de tamanho, os portes de reenvio são por nossa conta. Em devoluções com reembolso, os portes de devolução ficam a cargo do cliente.'],
  ],
];
?>
<div class="page-top"><div class="container"><span class="eyebrow">Ajuda</span><h1>FAQ</h1><p>Perguntas frequentes</p></div></div>
<section style="padding-top:50px"><div class="container prose-wrap">
  <?php foreach ($faq as $grupo => $qs): ?>
    <h2 style="font-size:1.6rem;margin:34px 0 16px"><?= e($grupo) ?></h2>
    <?php foreach ($qs as [$q, $a]): ?>
      <details class="faq reveal"><summary><?= e($q) ?></summary><p><?= $a /* HTML controlado, definido neste ficheiro */ ?></p></details>
    <?php endforeach; ?>
  <?php endforeach; ?>
  <p class="free-note" style="margin-top:40px">Não encontraste resposta? <a href="<?= url('contactos.php') ?>" style="text-decoration:underline">Fala connosco</a>.</p>
</div></section>
<?php require 'includes/footer.php'; ?>
