<?php
$pageTitle = 'Termos e condições'; $active = '';
require 'includes/header.php';
?>
<div class="page-top"><div class="container"><span class="eyebrow">Legal</span><h1>Termos e condições</h1><p>Última atualização: <?= date('d/m/Y') ?></p></div></div>
<section style="padding-top:50px"><div class="container prose-wrap"><div class="prose">
  <h2>1. Âmbito</h2>
  <p>Estes termos regulam a utilização do site <?= e(SITE_NAME) ?> e a compra de produtos através dele. Ao fazeres uma encomenda aceitas estes termos.</p>
  <p><b>Nota:</b> este site é um projeto escolar (PAP). O pagamento é simulado e nenhum valor real é cobrado.</p>
  <h2>2. Conta de cliente</h2>
  <p>Para finalizar encomendas é necessário ter conta. És responsável por manter a password confidencial e por fornecer dados verdadeiros.</p>
  <h2>3. Produtos e preços</h2>
  <p>Os preços estão em euros e incluem IVA à taxa legal em vigor. Os portes de envio são indicados no carrinho e no checkout; o envio é grátis acima de <?= money(PORTES_GRATIS_ACIMA) ?>. O stock apresentado é controlado por tamanho; em caso de rutura, a encomenda pode ser cancelada com reembolso.</p>
  <h2>4. Encomendas e pagamento</h2>
  <p>A encomenda fica registada com o estado "pendente" e segue os estados paga, enviada e concluída. Podemos cancelar encomendas por erro de preço evidente ou indisponibilidade.</p>
  <h2>5. Cupões de desconto</h2>
  <p>Cada cupão tem validade, valor mínimo de compra e limite de utilizações próprios. Não são acumuláveis entre si nem convertíveis em dinheiro.</p>
  <h2>6. Entregas</h2>
  <p>Entregamos em Portugal em 2 a 5 dias úteis após o envio. Os prazos são indicativos.</p>
  <h2>7. Trocas e devoluções</h2>
  <p>Aplica-se a <a href="<?= url('trocas.php') ?>">Política de trocas e devoluções</a>.</p>
  <h2>8. Propriedade intelectual</h2>
  <p>Marca, logótipos, textos e imagens pertencem a <?= e(SITE_NAME) ?> e não podem ser usados sem autorização.</p>
  <h2>9. Lei aplicável e litígios</h2>
  <p>Aplica-se a lei portuguesa. Em caso de litígio, o consumidor pode recorrer a uma entidade de resolução alternativa de litígios de consumo e ao Livro de Reclamações Eletrónico (livroreclamacoes.pt).</p>
  <h2>10. Contactos</h2>
  <p><?= e(LOJA_EMAIL) ?> · <?= e(LOJA_TELEFONE) ?></p>
</div></div></section>
<?php require 'includes/footer.php'; ?>
