<?php
require_once __DIR__ . '/../includes/functions.php';
if (admin_id()) redirect('admin/index.php');

$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    // proteção simples contra força bruta: 5 tentativas -> bloqueio de 5 minutos
    if (($_SESSION['adm_lock'] ?? 0) > time()) {
        $erro = 'Demasiadas tentativas. Tenta novamente dentro de alguns minutos.';
    } else {
        $s = db()->prepare('SELECT id, password FROM admins WHERE email = ?');
        $s->execute([strtolower(trim($_POST['email'] ?? ''))]);
        $a = $s->fetch();
        if ($a && password_verify($_POST['password'] ?? '', $a['password'])) {
            session_regenerate_id(true);
            unset($_SESSION['adm_tries'], $_SESSION['adm_lock']);
            $_SESSION['admin_id'] = (int)$a['id'];
            redirect('admin/index.php');
        }
        $_SESSION['adm_tries'] = ($_SESSION['adm_tries'] ?? 0) + 1;
        if ($_SESSION['adm_tries'] >= 5) { $_SESSION['adm_lock'] = time() + 300; $_SESSION['adm_tries'] = 0; }
        usleep(600000);
        $erro = 'Credenciais inválidas.';
    }
}
?>
<!DOCTYPE html>
<html lang="pt"><head>
<meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="robots" content="noindex,nofollow">
<title>Gestor | <?= e(SITE_NAME) ?></title>
<link rel="icon" type="image/png" href="<?= url('assets/favicon/favicon.png') ?>">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= url('assets/css/style.css') ?>">
<link rel="stylesheet" href="<?= url('assets/css/admin.css') ?>">
</head><body>
<div class="login-wrap"><div class="login-card">
  <div class="logo" style="margin-bottom:22px"><?= e(SITE_NAME) ?></div>
  <h1>Área de gestão</h1><p>Acesso reservado a administradores.</p>
  <?php if ($erro): ?><div class="flash error" style="animation:none;margin-bottom:16px"><?= e($erro) ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <div class="field"><label>Email</label><input type="email" name="email" required autofocus></div>
    <div class="field"><label>Password</label><input type="password" name="password" required></div>
    <button class="btn block">Entrar</button>
  </form>
</div></div>
</body></html>
