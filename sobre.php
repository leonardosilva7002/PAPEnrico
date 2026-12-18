<?php
$pageTitle = 'Sobre nós'; $active = 'sobre';
require 'includes/header.php';
// Edita aqui a equipa (nome, função)
$equipa = [
    ['Fundador', 'Direção criativa e design'],
    ['Produção', 'Tecidos, fornecedores e qualidade'],
    ['Comunicação', 'Redes sociais e conteúdos'],
    ['Apoio ao cliente', 'Encomendas, trocas e dúvidas'],
];
?>
<div class="page-top"><div class="container"><span class="eyebrow">A nossa história</span><h1>Sobre nós</h1></div></div>
<section style="padding-top:60px"><div class="container prose-wrap">
  <div class="prose reveal">
    <h2>A história</h2>
    <p><?= e(SITE_NAME) ?> nasceu de uma ideia simples: fazer streetwear para quem não segue tendências. Começámos com poucas peças, tecidos pesados e cortes oversized, e a vontade de criar uma marca com identidade própria.</p>
    <p>Cada coleção (drop) é pensada em pequenas quantidades. Preferimos fazer menos e melhor, com acabamentos que duram e peças que continuam a fazer sentido depois da estação.</p>
    <h2>A nossa missão</h2>
    <p>Vestir quem tem atitude, com roupa confortável, bem feita e a um preço justo. Queremos que cada cliente saiba exatamente o que está a comprar: stock real por tamanho, preços claros e uma política de trocas sem complicações.</p>
  </div>
  <div class="features" style="margin:50px 0">
    <div class="feat reveal"><span class="n">01</span><b>Qualidade</b><p>Algodão pesado (240gsm) e acabamentos reforçados.</p></div>
    <div class="feat reveal" data-delay=".1"><span class="n">02</span><b>Edição limitada</b><p>Pequenas séries, sem excessos de produção.</p></div>
    <div class="feat reveal" data-delay=".2"><span class="n">03</span><b>Transparência</b><p>Preços, stock e políticas sempre à vista.</p></div>
  </div>
  <div class="section-head reveal"><div><span class="eyebrow">Quem faz</span><h2>A equipa</h2></div></div>
  <div class="cats">
    <?php foreach ($equipa as $i => [$nome, $funcao]): ?>
      <div class="cat reveal" data-delay="<?= $i * .1 ?>"><div class="ph" style="height:90px;width:90px;border-radius:50%;font-size:1.6rem;margin-bottom:18px"><?= e(mb_strtoupper(mb_substr($nome, 0, 2))) ?></div><h3 style="font-size:1.2rem"><?= e($nome) ?></h3><small><?= e($funcao) ?></small></div>
    <?php endforeach; ?>
  </div>
</div></section>
<div class="cta-band"><div class="container reveal"><span class="eyebrow">Fala connosco</span><h2>Alguma dúvida?</h2><a href="<?= url('contactos.php') ?>" class="btn">Contactos →</a></div></div>
<?php require 'includes/footer.php'; ?>
