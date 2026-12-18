<?php
require_once 'includes/functions.php';
$erros = []; $v = ['nome' => '', 'email' => '', 'assunto' => '', 'mensagem' => ''];
if ($u = current_user()) { $v['nome'] = $u['nome']; $v['email'] = $u['email']; }

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
    if (!empty($_POST['website'])) redirect('contactos.php');          // honeypot anti-spam
    if (mb_strlen($v['nome']) < 2) $erros[] = 'Indica o teu nome.';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $erros[] = 'Email inválido.';
    if (mb_strlen($v['assunto']) < 3) $erros[] = 'Indica o assunto.';
    if (mb_strlen($v['mensagem']) < 10) $erros[] = 'A mensagem é demasiado curta.';
    // limite simples: 1 mensagem a cada 30 segundos por sessão
    if (!$erros && time() - ($_SESSION['ultima_msg'] ?? 0) < 30) $erros[] = 'Aguarda uns segundos antes de enviar outra mensagem.';
    if (!$erros) {
        db()->prepare('INSERT INTO mensagens (nome, email, assunto, mensagem) VALUES (?,?,?,?)')
            ->execute([mb_substr($v['nome'], 0, 100), mb_substr($v['email'], 0, 150), mb_substr($v['assunto'], 0, 150), mb_substr($v['mensagem'], 0, 5000)]);
        $_SESSION['ultima_msg'] = time();
        flash('success', 'Mensagem enviada! Respondemos o mais depressa possível.');
        redirect('contactos.php');
    }
}
$pageTitle = 'Contactos'; $active = 'contactos';
require 'includes/header.php';
$d = 0.01; $bbox = (LOJA_MAPA_LON - $d) . ',' . (LOJA_MAPA_LAT - $d) . ',' . (LOJA_MAPA_LON + $d) . ',' . (LOJA_MAPA_LAT + $d);
?>
<div class="page-top"><div class="container"><span class="eyebrow">Estamos aqui</span><h1>Contactos</h1></div></div>
<section style="padding-top:50px"><div class="container">
  <div class="row2" style="gap:50px;align-items:start">
    <div class="reveal">
      <h3 style="margin-bottom:20px">Envia-nos uma mensagem</h3>
      <?php foreach ($erros as $er): ?><div class="flash error" style="animation:none;margin-bottom:10px"><?= e($er) ?></div><?php endforeach; ?>
      <form method="post"><?= csrf_field() ?>
        <div style="position:absolute;left:-9999px" aria-hidden="true"><input name="website" tabindex="-1" autocomplete="off"></div>
        <div class="row2">
          <div class="field"><label>Nome</label><input name="nome" required value="<?= e($v['nome']) ?>"></div>
          <div class="field"><label>Email</label><input type="email" name="email" required value="<?= e($v['email']) ?>"></div>
        </div>
        <div class="field"><label>Assunto</label><input name="assunto" required value="<?= e($v['assunto']) ?>"></div>
        <div class="field"><label>Mensagem</label><textarea name="mensagem" required minlength="10"><?= e($v['mensagem']) ?></textarea></div>
        <button class="btn">Enviar mensagem</button>
      </form>
    </div>
    <div class="reveal" data-delay=".15">
      <div class="summary" style="position:static">
        <h3>Informações</h3>
        <p><span class="label">Morada</span><?= e(LOJA_MORADA) ?></p><br>
        <p><span class="label">Email</span><a href="mailto:<?= e(LOJA_EMAIL) ?>" style="text-decoration:underline"><?= e(LOJA_EMAIL) ?></a></p><br>
        <p><span class="label">Telefone</span><?= e(LOJA_TELEFONE) ?></p><br>
        <p><span class="label">Horário</span><?= e(LOJA_HORARIO) ?></p>
      </div>
      <iframe class="mapa" title="Mapa" loading="lazy" src="https://www.openstreetmap.org/export/embed.html?bbox=<?= e($bbox) ?>&amp;layer=mapnik&amp;marker=<?= LOJA_MAPA_LAT ?>%2C<?= LOJA_MAPA_LON ?>"></iframe>
    </div>
  </div>
</div></section>
<?php require 'includes/footer.php'; ?>
