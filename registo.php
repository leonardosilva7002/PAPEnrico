<?php
require_once 'includes/functions.php';
if (user_id()) redirect('conta.php');
$erros = []; $v = ['nome' => '', 'email' => '', 'telefone' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $v['nome'] = trim($_POST['nome'] ?? ''); $v['email'] = strtolower(trim($_POST['email'] ?? '')); $v['telefone'] = trim($_POST['telefone'] ?? '');
    $pass = $_POST['password'] ?? ''; $pass2 = $_POST['password2'] ?? '';
    if (mb_strlen($v['nome']) < 2) $erros[] = 'Indica o teu nome.';
    if (!filter_var($v['email'], FILTER_VALIDATE_EMAIL)) $erros[] = 'Email inválido.';
    if (strlen($pass) < 6) $erros[] = 'A password deve ter pelo menos 6 caracteres.';
    if ($pass !== $pass2) $erros[] = 'As passwords não coincidem.';
    if (!$erros) {
        $s = db()->prepare('SELECT id FROM utilizadores WHERE email = ?'); $s->execute([$v['email']]);
        if ($s->fetch()) $erros[] = 'Já existe uma conta com esse email.';
    }
    if (!$erros) {
        $s = db()->prepare('INSERT INTO utilizadores (nome, email, password, telefone) VALUES (?,?,?,?)');
        $s->execute([$v['nome'], $v['email'], password_hash($pass, PASSWORD_DEFAULT), $v['telefone'] ?: null]);
        session_regenerate_id(true);
        $_SESSION['user_id'] = (int)db()->lastInsertId();
        flash('success', 'Conta criada com sucesso. Bem-vindo!');
        redirect('loja.php');
    }
}
$pageTitle = 'Criar conta'; $active = 'login';
require 'includes/header.php';
?>
<div class="container"><div class="form-box reveal">
  <h1>Criar conta</h1><p>Precisas de uma conta apenas para finalizar encomendas.</p>
  <?php foreach ($erros as $er): ?><div class="flash error" style="animation:none;margin-bottom:10px"><?= e($er) ?></div><?php endforeach; ?>
  <form method="post"><?= csrf_field() ?>
    <div class="field"><label>Nome</label><input name="nome" required value="<?= e($v['nome']) ?>"></div>
    <div class="field"><label>Email</label><input type="email" name="email" required value="<?= e($v['email']) ?>"></div>
    <div class="field"><label>Telefone (opcional)</label><input name="telefone" value="<?= e($v['telefone']) ?>"></div>
    <div class="row2">
      <div class="field"><label>Password</label><input type="password" name="password" required minlength="6"></div>
      <div class="field"><label>Repetir</label><input type="password" name="password2" required></div>
    </div>
    <button class="btn block">Criar conta</button>
  </form>
  <div class="alt">Já tens conta? <a href="<?= url('login.php') ?>">Entrar</a></div>
</div></div>
<?php require 'includes/footer.php'; ?>
