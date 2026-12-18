<?php
require_once 'includes/functions.php';
require_login();
$user = current_user();
if (!$user) { unset($_SESSION['user_id']); redirect('login.php'); }
$erros = []; $erros2 = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    if (($_POST['acao'] ?? '') === 'dados') {
        $nome = trim($_POST['nome'] ?? ''); $email = strtolower(trim($_POST['email'] ?? '')); $tel = trim($_POST['telefone'] ?? '');
        if (mb_strlen($nome) < 2) $erros[] = 'Indica o teu nome.';
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) $erros[] = 'Email inválido.';
        if ($tel !== '' && !preg_match('/^\+?[0-9 ]{9,15}$/', $tel)) $erros[] = 'Telefone inválido.';
        if (!$erros) {
            $s = db()->prepare('SELECT id FROM utilizadores WHERE email = ? AND id <> ?'); $s->execute([$email, $user['id']]);
            if ($s->fetch()) $erros[] = 'Esse email já está a ser usado por outra conta.';
        }
        if (!$erros) {
            db()->prepare('UPDATE utilizadores SET nome = ?, email = ?, telefone = ? WHERE id = ?')->execute([$nome, $email, $tel ?: null, $user['id']]);
            flash('success', 'Dados atualizados.'); redirect('perfil.php');
        }
        $user['nome'] = $nome; $user['email'] = $email; $user['telefone'] = $tel;
    } elseif (($_POST['acao'] ?? '') === 'password') {
        $s = db()->prepare('SELECT password FROM utilizadores WHERE id = ?'); $s->execute([$user['id']]);
        if (!password_verify($_POST['atual'] ?? '', $s->fetchColumn())) $erros2[] = 'A password atual está incorreta.';
        elseif (strlen($_POST['nova'] ?? '') < 6) $erros2[] = 'A nova password deve ter pelo menos 6 caracteres.';
        elseif ($_POST['nova'] !== ($_POST['nova2'] ?? '')) $erros2[] = 'As passwords não coincidem.';
        else {
            db()->prepare('UPDATE utilizadores SET password = ? WHERE id = ?')->execute([password_hash($_POST['nova'], PASSWORD_DEFAULT), $user['id']]);
            session_regenerate_id(true);
            flash('success', 'Password alterada com sucesso.'); redirect('perfil.php');
        }
    }
}
$pageTitle = 'Os meus dados'; $active = 'conta';
require 'includes/header.php';
?>
<div class="page-top"><div class="container"><h1>Os meus dados</h1><p><?= e($user['email']) ?></p></div></div>
<section style="padding-top:40px"><div class="container">
  <?php conta_nav('perfil'); ?>
  <div class="row2" style="align-items:start;gap:40px">
    <div>
      <h3 style="margin-bottom:20px">Dados pessoais</h3>
      <?php foreach ($erros as $er): ?><div class="flash error" style="animation:none;margin-bottom:10px"><?= e($er) ?></div><?php endforeach; ?>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="dados">
        <div class="field"><label>Nome</label><input name="nome" required value="<?= e($user['nome']) ?>"></div>
        <div class="field"><label>Email</label><input type="email" name="email" required value="<?= e($user['email']) ?>"></div>
        <div class="field"><label>Telefone</label><input name="telefone" value="<?= e($user['telefone'] ?? '') ?>"></div>
        <button class="btn">Guardar dados</button>
      </form>
    </div>
    <div>
      <h3 style="margin-bottom:20px">Alterar password</h3>
      <?php foreach ($erros2 as $er): ?><div class="flash error" style="animation:none;margin-bottom:10px"><?= e($er) ?></div><?php endforeach; ?>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="password">
        <div class="field"><label>Password atual</label><input type="password" name="atual" required></div>
        <div class="field"><label>Nova password</label><input type="password" name="nova" required minlength="6"></div>
        <div class="field"><label>Repetir nova password</label><input type="password" name="nova2" required></div>
        <button class="btn ghost">Alterar password</button>
      </form>
    </div>
  </div>
</div></section>
<?php require 'includes/footer.php'; ?>
