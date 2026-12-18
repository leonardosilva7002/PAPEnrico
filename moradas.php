<?php
require_once 'includes/functions.php';
require_login();
$user = current_user();
if (!$user) { unset($_SESSION['user_id']); redirect('login.php'); }
$erros = [];
$v = ['etiqueta' => 'Casa', 'nome' => $user['nome'], 'telefone' => $user['telefone'] ?? '', 'morada' => '', 'codigo_postal' => '', 'cidade' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $acao = $_POST['acao'] ?? ''; $mid = (int)($_POST['id'] ?? 0);
    if ($acao === 'criar') {
        foreach ($v as $k => $_) $v[$k] = trim($_POST[$k] ?? '');
        if ($v['etiqueta'] === '') $v['etiqueta'] = 'Casa';
        $erros = validar_morada($v);
        if (!$erros) {
            $tem = db()->prepare('SELECT COUNT(*) FROM moradas WHERE utilizador_id = ?'); $tem->execute([$user['id']]);
            db()->prepare('INSERT INTO moradas (utilizador_id, etiqueta, nome, telefone, morada, codigo_postal, cidade, principal) VALUES (?,?,?,?,?,?,?,?)')
                ->execute([$user['id'], mb_substr($v['etiqueta'], 0, 40), $v['nome'], $v['telefone'], $v['morada'], $v['codigo_postal'], $v['cidade'], $tem->fetchColumn() == 0 ? 1 : 0]);
            flash('success', 'Morada adicionada.'); redirect('moradas.php');
        }
    } elseif ($acao === 'principal') {
        db()->prepare('UPDATE moradas SET principal = (id = ?) WHERE utilizador_id = ?')->execute([$mid, $user['id']]);
        flash('success', 'Morada principal atualizada.'); redirect('moradas.php');
    } elseif ($acao === 'apagar') {
        db()->prepare('DELETE FROM moradas WHERE id = ? AND utilizador_id = ?')->execute([$mid, $user['id']]);
        // garante que continua a existir uma principal
        $tp = db()->prepare('SELECT COUNT(*) FROM moradas WHERE utilizador_id = ? AND principal = 1'); $tp->execute([$user['id']]);
        if (!$tp->fetchColumn()) db()->prepare('UPDATE moradas SET principal = 1 WHERE utilizador_id = ? ORDER BY id LIMIT 1')->execute([$user['id']]);
        flash('success', 'Morada removida.'); redirect('moradas.php');
    }
}
$s = db()->prepare('SELECT * FROM moradas WHERE utilizador_id = ? ORDER BY principal DESC, id'); $s->execute([$user['id']]); $lista = $s->fetchAll();
$pageTitle = 'As minhas moradas'; $active = 'conta';
require 'includes/header.php';
?>
<div class="page-top"><div class="container"><h1>As minhas moradas</h1><p>Usadas para preencher o checkout mais depressa.</p></div></div>
<section style="padding-top:40px"><div class="container">
  <?php conta_nav('moradas'); ?>
  <div class="row2" style="align-items:start;gap:40px">
    <div>
      <?php if (!$lista): ?><div class="empty">Ainda não guardaste nenhuma morada.</div><?php endif; ?>
      <?php foreach ($lista as $m): ?>
      <div class="summary" style="position:static;margin-bottom:16px">
        <div class="sum-line" style="align-items:center"><strong><?= e($m['etiqueta']) ?></strong><?php if ($m['principal']): ?><span class="status paga">Principal</span><?php endif; ?></div>
        <p style="color:var(--light)"><?= e($m['nome']) ?> · <?= e($m['telefone']) ?><br><?= e($m['morada']) ?><br><?= e($m['codigo_postal']) ?> <?= e($m['cidade']) ?></p>
        <div style="display:flex;gap:10px;margin-top:14px;flex-wrap:wrap">
          <?php if (!$m['principal']): ?>
          <form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="principal"><input type="hidden" name="id" value="<?= $m['id'] ?>"><button class="btn small ghost">Tornar principal</button></form>
          <?php endif; ?>
          <form method="post" data-confirm="Remover esta morada?"><?= csrf_field() ?><input type="hidden" name="acao" value="apagar"><input type="hidden" name="id" value="<?= $m['id'] ?>"><button class="btn small danger">Remover</button></form>
        </div>
      </div>
      <?php endforeach; ?>
    </div>
    <div>
      <h3 style="margin-bottom:20px">Nova morada</h3>
      <?php foreach ($erros as $er): ?><div class="flash error" style="animation:none;margin-bottom:10px"><?= e($er) ?></div><?php endforeach; ?>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="criar">
        <div class="field"><label>Etiqueta (ex.: Casa, Trabalho)</label><input name="etiqueta" value="<?= e($v['etiqueta']) ?>"></div>
        <div class="row2">
          <div class="field"><label>Nome</label><input name="nome" required value="<?= e($v['nome']) ?>"></div>
          <div class="field"><label>Telefone</label><input name="telefone" required value="<?= e($v['telefone']) ?>"></div>
        </div>
        <div class="field"><label>Morada</label><input name="morada" required value="<?= e($v['morada']) ?>"></div>
        <div class="row2">
          <div class="field"><label>Código postal</label><input name="codigo_postal" placeholder="0000-000" required value="<?= e($v['codigo_postal']) ?>"></div>
          <div class="field"><label>Cidade</label><input name="cidade" required value="<?= e($v['cidade']) ?>"></div>
        </div>
        <button class="btn">Guardar morada</button>
      </form>
    </div>
  </div>
</div></section>
<?php require 'includes/footer.php'; ?>
