<?php
$pageTitle = 'Privacidade e cookies'; $active = '';
require 'includes/header.php';
?>
<div class="page-top"><div class="container"><span class="eyebrow">Legal</span><h1>Privacidade e cookies</h1><p>Última atualização: <?= date('d/m/Y') ?></p></div></div>
<section style="padding-top:50px"><div class="container prose-wrap"><div class="prose">
  <h2>1. Quem é o responsável</h2>
  <p>O responsável pelo tratamento dos teus dados é <?= e(SITE_NAME) ?> (<?= e(LOJA_MORADA) ?>), contactável em <a href="mailto:<?= e(LOJA_EMAIL) ?>"><?= e(LOJA_EMAIL) ?></a>.</p>
  <h2>2. Que dados recolhemos</h2>
  <ul>
    <li><b>Conta:</b> nome, email, telefone (opcional) e password (guardada de forma cifrada, nunca em texto).</li>
    <li><b>Encomendas:</b> moradas de entrega, artigos comprados, método de pagamento escolhido e valores.</li>
    <li><b>Contactos:</b> nome, email e mensagem que nos enviares pelo formulário.</li>
    <li><b>Favoritos e moradas guardadas:</b> para tornar as tuas compras mais rápidas.</li>
  </ul>
  <h2>3. Para que usamos</h2>
  <p>Para processar e entregar encomendas, gerir a tua conta, responder a pedidos de contacto, emitir faturas e cumprir obrigações legais. Não vendemos os teus dados.</p>
  <h2>4. Fundamento e conservação</h2>
  <p>Execução do contrato (encomendas e conta), obrigação legal (faturação) e interesse legítimo (segurança e apoio ao cliente). Os dados de encomendas são conservados pelo prazo exigido por lei; os restantes até pedires a eliminação.</p>
  <h2>5. Os teus direitos (RGPD)</h2>
  <p>Podes aceder, retificar, apagar, limitar, opor-te e pedir a portabilidade dos teus dados. Podes corrigir os dados em <a href="<?= url('perfil.php') ?>">Os meus dados</a> ou escrever-nos. Tens ainda direito a apresentar reclamação à CNPD (cnpd.pt).</p>
  <h2>6. Cookies</h2>
  <p>Usamos apenas cookies <b>estritamente necessários</b>:</p>
  <ul>
    <li><b>PHPSESSID</b>: mantém a sessão iniciada e o carrinho de compras. Termina ao fechar o navegador.</li>
    <li><b>Preferência de cookies</b> (armazenamento local): lembra que viste o aviso de cookies.</li>
  </ul>
  <p>Não usamos cookies de publicidade nem de rastreio. Os tipos de letra são carregados do Google Fonts e o mapa dos contactos do OpenStreetMap, que podem ver o teu endereço IP.</p>
  <h2>7. Segurança</h2>
  <p>As passwords são cifradas, os formulários têm proteção CSRF e o acesso à administração é separado do acesso de clientes.</p>
</div></div></section>
<?php require 'includes/footer.php'; ?>
