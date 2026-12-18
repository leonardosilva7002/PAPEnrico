<?php
$pageTitle = 'Início'; $active = 'home';
require 'includes/header.php';
$destaques = db()->query(produtos_sql('p.destaque = 1', 'p.criado_em DESC', 'LIMIT 8'))->fetchAll();
if (count($destaques) < 4) $destaques = db()->query(produtos_sql('1=1', 'p.criado_em DESC', 'LIMIT 8'))->fetchAll();
$cats = db()->query('SELECT c.*, (SELECT COUNT(*) FROM produtos WHERE categoria_id = c.id AND ativo = 1) AS total FROM categorias c ORDER BY c.nome')->fetchAll();
?>
<section class="hero">
  <div class="hero-grid"></div>
  <div class="container hero-inner">
    <div>
      <span class="eyebrow">Nova coleção · <?= date('Y') ?></span>
      <h1>
        <span class="line"><span>Veste</span></span>
        <span class="line"><span>a tua</span></span>
        <span class="line"><span>atitude</span></span>
      </h1>
      <p>Streetwear moderno, cortes oversized e peças pensadas para a rua. Qualidade que se sente, estilo que se vê.</p>
      <div class="cta">
        <a href="<?= url('loja.php') ?>" class="btn">Explorar loja →</a>
        <a href="#categorias" class="btn ghost">Categorias</a>
      </div>
    </div>
    <div class="hero-art">
      <div class="big">OC</div>
      <div class="tag"><span>Streetwear</span><span>Drop 01</span></div>
    </div>
  </div>
  <div class="scroll-hint"></div>
</section>

<div class="marquee"><div class="marquee-track">
  <?php for ($i = 0; $i < 2; $i++): foreach (['Streetwear','Oversized','Novos drops','Edição limitada','Envio rápido','Qualidade premium'] as $w): ?>
    <span><?= $w ?></span><span>✦</span>
  <?php endforeach; endfor; ?>
</div></div>

<section id="categorias">
  <div class="container">
    <div class="section-head reveal"><div><span class="eyebrow">Explora</span><h2>Categorias</h2></div></div>
    <div class="cats">
      <?php foreach ($cats as $i => $c): ?>
        <a class="cat reveal" data-delay="<?= $i * .1 ?>" href="<?= url('loja.php?categoria=' . urlencode($c['slug'])) ?>">
          <h3><?= e($c['nome']) ?></h3><small><?= (int)$c['total'] ?> produtos</small><span class="arrow">→</span>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<section style="padding-top:0">
  <div class="container">
    <div class="section-head reveal">
      <div><span class="eyebrow">Seleção</span><h2>Em destaque</h2></div>
      <a href="<?= url('loja.php') ?>" class="btn ghost small">Ver tudo</a>
    </div>
    <?php if ($destaques): ?>
    <div class="grid">
      <?php foreach ($destaques as $i => $p): $delay = ($i % 4) * .1; include 'includes/card.php'; endforeach; ?>
    </div>
    <?php else: ?><div class="empty">Ainda não há produtos.</div><?php endif; ?>
  </div>
</section>

<section style="padding-top:0">
  <div class="container features">
    <div class="feat reveal"><span class="n">01</span><b>Envio rápido</b><p>Portes grátis acima de <?= money(PORTES_GRATIS_ACIMA) ?>.</p></div>
    <div class="feat reveal" data-delay=".1"><span class="n">02</span><b>Qualidade premium</b><p>Tecidos pesados e acabamentos que duram.</p></div>
    <div class="feat reveal" data-delay=".2"><span class="n">03</span><b>Pagamento flexível</b><p>MB Way, Multibanco ou na entrega.</p></div>
    <div class="feat reveal" data-delay=".3"><span class="n">04</span><b>Stock real</b><p>Vês sempre o que está disponível por tamanho.</p></div>
  </div>
</section>

<?php $promo = db()->query("SELECT codigo, tipo, valor FROM cupoes WHERE ativo = 1 AND usos_max IS NULL AND minimo = 0 AND (validade IS NULL OR validade >= CURDATE()) ORDER BY id LIMIT 1")->fetch();
$ultimo = db()->query('SELECT titulo, slug FROM posts WHERE publicado = 1 ORDER BY criado_em DESC LIMIT 1')->fetch(); ?>
<?php if ($promo || $ultimo): ?>
<section style="padding-top:0"><div class="container">
  <?php if ($promo): ?>
  <div class="promo reveal">
    <div><span class="eyebrow">Oferta</span><h3>-<?= $promo['tipo'] === 'percentagem' ? (float)$promo['valor'] . '%' : money($promo['valor']) ?> na tua compra</h3><p>Usa o código <code><?= e($promo['codigo']) ?></code> no carrinho.</p></div>
    <a href="<?= url('loja.php') ?>" class="btn">Aproveitar →</a>
  </div>
  <?php endif; ?>
  <?php if ($ultimo): ?>
  <p class="free-note reveal" style="margin-top:20px">Novidade: <a href="<?= url('post.php?slug=' . urlencode($ultimo['slug'])) ?>" style="text-decoration:underline"><?= e($ultimo['titulo']) ?></a> · <a href="<?= url('blog.php') ?>" style="text-decoration:underline">ver todas</a></p>
  <?php endif; ?>
</div></section>
<?php endif; ?>

<div class="cta-band">
  <div class="container reveal">
    <span class="eyebrow">Pronto?</span>
    <h2>Encontra o teu estilo</h2>
    <a href="<?= url('loja.php') ?>" class="btn">Ir para a loja →</a>
  </div>
</div>
<?php require 'includes/footer.php'; ?>
