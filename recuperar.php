<?php
require_once 'includes/functions.php';
if (user_id()) redirect('perfil.php');
$link = ''; $enviado = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $enviado = true;                                   // resposta igual exista ou não o email (não revela contas)
    $s = db()->prepare('SELECT id FROM utilizadores WHERE email = ? AND ativo = 1'); $s->execute([$email]);
    if ($uid = $s->fetchColumn()) {
        $token = bin2hex(random_bytes(32));
        db()->prepare('UPDATE password_resets SET usado = 1 WHERE utilizador_id = ?')->execute([$uid]);
        db()->prepare('INSERT INTO password_resets (utilizador_id, token_hash, expira_em) VALUES (?,?,DATE_ADD(NOW(), INTERVAL 1 HOUR))')
            ->execute([$uid, hash('sha256', $token)]);
        $host = (isset($_SERVER['HTTPS']) ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'];
        $url = $host . url('redefinir.php?token=' . $token);
        if (RESET_MOSTRAR_LINK) $link = $url;
        else @mail($email, 'Recuperar password - ' . SITE_NAME, "Para definires uma nova password abre este link (válido 1 hora):\n$url", 'From: ' . LOJA_EMAIL);
    }
}
$pageTitle = 'Recuperar password'; $active = 'login';
require 'includes/header.php';
?>
<div class="container"><div class="form-box reveal">
  <h1>Recuperar password</h1><p>Indica o teu email e enviamos-te um link para definires uma nova password.</p>
  <?php if ($enviado): ?>
    <div class="flash success" style="animation:none;margin-bottom:16px">Se existir uma conta com esse email, foi enviado um link de recuperação (válido durante 1 hora).</div>
    <?php if ($link): ?>
      <div class="summary" style="position:static;margin-bottom:16px">
        <p class="free-note" style="margin-top:0">Modo local (sem servidor de email): usa este link.</p>
        <a class="btn block" href="<?= e($link) ?>">Definir nova password</a>
      </div>
    <?php endif; ?>
  <?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <div class="field"><label>Email</label><input type="email" name="email" required autofocus></div>
    <button class="btn block">Enviar link</button>
  </form>
  <div class="alt"><a href="<?= url('login.php') ?>">← Voltar a entrar</a></div>
</div></div>
<?php require 'includes/footer.php'; ?>
