<?php
require_once 'includes/functions.php';
$token = $_GET['token'] ?? $_POST['token'] ?? '';
$s = db()->prepare('SELECT id, utilizador_id FROM password_resets WHERE token_hash = ? AND usado = 0 AND expira_em > NOW()');
$s->execute([hash('sha256', $token)]);
$reset = $s->fetch();
$erro = '';

if ($reset && $_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $p1 = $_POST['password'] ?? ''; $p2 = $_POST['password2'] ?? '';
    if (strlen($p1) < 6) $erro = 'A password deve ter pelo menos 6 caracteres.';
    elseif ($p1 !== $p2) $erro = 'As passwords não coincidem.';
    else {
        db()->prepare('UPDATE utilizadores SET password = ? WHERE id = ?')->execute([password_hash($p1, PASSWORD_DEFAULT), $reset['utilizador_id']]);
        db()->prepare('UPDATE password_resets SET usado = 1 WHERE utilizador_id = ?')->execute([$reset['utilizador_id']]);
        flash('success', 'Password alterada. Já podes entrar.');
        redirect('login.php');
    }
}
$pageTitle = 'Nova password'; $active = 'login';
require 'includes/header.php';
?>
<div class="container"><div class="form-box reveal">
  <h1>Nova password</h1>
  <?php if (!$reset): ?>
    <p>Este link é inválido ou já expirou.</p>
    <a class="btn" href="<?= url('recuperar.php') ?>">Pedir novo link</a>
  <?php else: ?>
    <p>Escolhe a tua nova password.</p>
    <?php if ($erro): ?><div class="flash error" style="animation:none;margin-bottom:16px"><?= e($erro) ?></div><?php endif; ?>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="token" value="<?= e($token) ?>">
      <div class="field"><label>Nova password</label><input type="password" name="password" required minlength="6" autofocus></div>
      <div class="field"><label>Repetir password</label><input type="password" name="password2" required></div>
      <button class="btn block">Guardar</button>
    </form>
  <?php endif; ?>
</div></div>
<?php require 'includes/footer.php'; ?>
