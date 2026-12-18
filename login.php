<?php
require_once 'includes/functions.php';
$next = $_GET['next'] ?? $_POST['next'] ?? '';
// só permite redirecionar para caminhos internos (e nunca para o gestor)
$nextSafe = (str_starts_with($next, BASE_URL . '/') && !str_contains($next, '//') && !str_contains($next, '/admin')) ? $next : 'loja.php';
if (user_id()) redirect($nextSafe);

$erro = ''; $email = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $email = strtolower(trim($_POST['email'] ?? ''));
    $s = db()->prepare('SELECT id, password, ativo FROM utilizadores WHERE email = ?'); $s->execute([$email]);
    $u = $s->fetch();
    if ($u && !$u['ativo'] && password_verify($_POST['password'] ?? '', $u['password'])) {
        $erro = 'Esta conta foi desativada. Contacta-nos para mais informações.';
    } elseif ($u && $u['ativo'] && password_verify($_POST['password'] ?? '', $u['password'])) {
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)$u['id'];
        flash('success', 'Sessão iniciada.');
        redirect($nextSafe);
    }
    if (!$erro) $erro = 'Email ou password incorretos.';
}
$pageTitle = 'Entrar'; $active = 'login';
require 'includes/header.php';
?>
<div class="container"><div class="form-box reveal">
  <h1>Entrar</h1><p>Acede à tua conta para finalizar encomendas.</p>
  <?php if ($erro): ?><div class="flash error" style="animation:none;margin-bottom:16px"><?= e($erro) ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <input type="hidden" name="next" value="<?= e($next) ?>">
    <div class="field"><label>Email</label><input type="email" name="email" required value="<?= e($email) ?>" autofocus></div>
    <div class="field"><label>Password</label><input type="password" name="password" required></div>
    <button class="btn block">Entrar</button>
  </form>
  <div class="alt"><a href="<?= url('recuperar.php') ?>">Esqueci-me da password</a></div>
  <div class="alt">Ainda não tens conta? <a href="<?= url('registo.php') ?>">Criar conta</a></div>
</div></div>
<?php require 'includes/footer.php'; ?>
