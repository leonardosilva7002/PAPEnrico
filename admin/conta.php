<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$erro = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $s = db()->prepare('SELECT password FROM admins WHERE id = ?'); $s->execute([admin_id()]);
    $hash = $s->fetchColumn();
    $novo = $_POST['nova'] ?? '';
    if (!password_verify($_POST['atual'] ?? '', $hash)) $erro = 'A password atual está incorreta.';
    elseif (strlen($novo) < 8) $erro = 'A nova password deve ter pelo menos 8 caracteres.';
    elseif ($novo !== ($_POST['nova2'] ?? '')) $erro = 'As passwords não coincidem.';
    else {
        db()->prepare('UPDATE admins SET password = ? WHERE id = ?')->execute([password_hash($novo, PASSWORD_DEFAULT), admin_id()]);
        session_regenerate_id(true);
        flash('success', 'Password alterada com sucesso.');
        redirect('admin/conta.php');
    }
}
$pageTitle = 'Password'; $active = 'conta';
require __DIR__ . '/includes/header.php';
?>
<h1>Alterar password</h1><p class="sub">Muda a password por defeito assim que possível.</p>
<div class="panel" style="max-width:480px">
  <?php if ($erro): ?><div class="flash error" style="animation:none;margin-bottom:16px"><?= e($erro) ?></div><?php endif; ?>
  <form method="post"><?= csrf_field() ?>
    <div class="field"><label>Password atual</label><input type="password" name="atual" required></div>
    <div class="field"><label>Nova password (mín. 8)</label><input type="password" name="nova" required minlength="8"></div>
    <div class="field"><label>Repetir nova password</label><input type="password" name="nova2" required></div>
    <button class="btn">Guardar</button>
  </form>
</div>
<?php require __DIR__ . '/includes/footer.php'; ?>
