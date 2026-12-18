</main>
<footer class="footer">
  <div class="container">
    <div class="foot-grid">
      <div>
        <a href="<?= url('index.php') ?>" class="logo"><?= e(SITE_NAME) ?></a>
        <p>Streetwear feito para quem não segue tendências. Peças de qualidade, cortes modernos e atitude.</p>
      </div>
      <div>
        <h4>Loja</h4>
        <ul>
          <li><a href="<?= url('loja.php') ?>">Todos os produtos</a></li>
          <?php foreach (db()->query('SELECT nome, slug FROM categorias ORDER BY nome') as $c): ?>
            <li><a href="<?= url('loja.php?categoria=' . urlencode($c['slug'])) ?>"><?= e($c['nome']) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </div>
      <div>
        <h4>Informação</h4>
        <ul>
          <li><a href="<?= url('sobre.php') ?>">Sobre nós</a></li>
          <li><a href="<?= url('blog.php') ?>">Novidades</a></li>
          <li><a href="<?= url('faq.php') ?>">FAQ</a></li>
          <li><a href="<?= url('contactos.php') ?>">Contactos</a></li>
        </ul>
      </div>
      <div>
        <h4>Conta</h4>
        <ul>
          <li><a href="<?= url('conta.php') ?>">As minhas encomendas</a></li>
          <li><a href="<?= url('carrinho.php') ?>">Carrinho</a></li>
          <li><a href="<?= url('favoritos.php') ?>">Favoritos</a></li>
          <li><a href="<?= url('registo.php') ?>">Criar conta</a></li>
        </ul>
      </div>
      <div>
        <h4>Legal</h4>
        <ul>
          <li><a href="<?= url('privacidade.php') ?>">Privacidade e cookies</a></li>
          <li><a href="<?= url('termos.php') ?>">Termos e condições</a></li>
          <li><a href="<?= url('trocas.php') ?>">Trocas e devoluções</a></li>
        </ul>
      </div>
    </div>
    <div class="copy"><span>© <?= date('Y') ?> <?= e(SITE_NAME) ?>. Todos os direitos reservados.</span><span>Projeto PAP — GPSI</span></div>
  </div>
</footer>
<div class="cookie-bar" id="cookieBar" hidden>
  <p>Usamos apenas cookies essenciais (sessão e carrinho). <a href="<?= url('privacidade.php') ?>" style="text-decoration:underline">Saber mais</a></p>
  <button class="btn small" id="cookieOk">Entendi</button>
</div>
<script src="<?= url('assets/js/main.js') ?>"></script>
</body>
</html>
