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
        <h4>Conta</h4>
        <ul>
          <li><a href="<?= url('conta.php') ?>">As minhas encomendas</a></li>
          <li><a href="<?= url('carrinho.php') ?>">Carrinho</a></li>
          <li><a href="<?= url('registo.php') ?>">Criar conta</a></li>
        </ul>
      </div>
    </div>
    <div class="copy"><span>© <?= date('Y') ?> <?= e(SITE_NAME) ?>. Todos os direitos reservados.</span><span>Projeto PAP — GPSI</span></div>
  </div>
</footer>
<script src="<?= url('assets/js/main.js') ?>"></script>
</body>
</html>
