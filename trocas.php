<?php
$pageTitle = 'Trocas e devoluções'; $active = '';
require 'includes/header.php';
?>
<div class="page-top"><div class="container"><span class="eyebrow">Legal</span><h1>Trocas e devoluções</h1><p>Última atualização: <?= date('d/m/Y') ?></p></div></div>
<section style="padding-top:50px"><div class="container prose-wrap"><div class="prose">
  <h2>Direito de livre resolução (14 dias)</h2>
  <p>Tens 14 dias, a contar da receção da encomenda, para desistir da compra sem teres de indicar o motivo, nos termos da lei portuguesa. Reembolsamos o valor dos artigos (e dos portes de envio iniciais) no prazo de 14 dias após recebermos a devolução.</p>
  <h2>Trocas de tamanho (30 dias)</h2>
  <p>Aceitamos trocas de tamanho ou de artigo até 30 dias após a entrega, sujeitas a stock. Os portes do reenvio são por nossa conta.</p>
  <h2>Condições dos artigos</h2>
  <ul>
    <li>Têm de estar sem uso, lavagem ou alterações, com etiquetas e na embalagem original.</li>
    <li>Acessórios (ex.: bonés) só são devolvidos se estiverem selados/sem sinais de uso.</li>
    <li>Peças personalizadas ou em edição limitada marcadas como "sem troca" ficam excluídas.</li>
  </ul>
  <h2>Como pedir uma troca ou devolução</h2>
  <ol>
    <li>Entra na tua conta e abre a encomenda em <a href="<?= url('conta.php') ?>">Encomendas</a> (podes imprimir a fatura).</li>
    <li>Envia-nos o número da encomenda, os artigos e o motivo pelo <a href="<?= url('contactos.php') ?>">formulário de contactos</a> ou para <?= e(LOJA_EMAIL) ?>.</li>
    <li>Respondemos com as instruções de envio. Devolve o pacote para: <?= e(LOJA_MORADA) ?>.</li>
    <li>Após receção e verificação, tratamos da troca ou do reembolso pelo mesmo método de pagamento.</li>
  </ol>
  <h2>Artigos com defeito</h2>
  <p>Se receberes um artigo com defeito ou diferente do encomendado, contacta-nos de imediato. Assumimos todos os custos e fazemos a troca ou o reembolso total.</p>
  <h2>Portes de devolução</h2>
  <p>Nas devoluções com reembolso os portes de devolução são suportados pelo cliente, salvo defeito ou erro nosso.</p>
</div></div></section>
<?php require 'includes/footer.php'; ?>
