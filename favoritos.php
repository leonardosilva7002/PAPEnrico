<?php
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {          // adicionar / remover favorito
    csrf_check();
    require_login();
    $pid = (int)($_POST['produto_id'] ?? 0);
    $voltar = $_POST['voltar'] ?? '';
    $voltar = (str_starts_with($voltar, BASE_URL . '/') && !str_contains($voltar, '//') && !str_contains($voltar, '/admin')) ? $voltar : 'favoritos.php';
    if (in_array($pid, favorito_ids(), true)) {
        db()->prepare('DELETE FROM favoritos WHERE utilizador_id = ? AND produto_id = ?')->execute([user_id(), $pid]);
        flash('info', 'Removido dos favoritos.');
    } else {
        $ok = db()->prepare('SELECT 1 FROM produtos WHERE id = ? AND ativo = 1'); $ok->execute([$pid]);
        if ($ok->fetch()) { db()->prepare('INSERT IGNORE INTO favoritos (utilizador_id, produto_id) VALUES (?,?)')->execute([user_id(), $pid]); flash('success', 'Adicionado aos favoritos.'); }
    }
    redirect($voltar);
}

require_login();
$user = current_user();
if (!$user) { unset($_SESSION['user_id']); redirect('login.php'); }
$pageTitle = 'Favoritos'; $active = 'conta';
require 'includes/header.php';
$s = db()->prepare(produtos_sql('p.id IN (SELECT produto_id FROM favoritos WHERE utilizador_id = ?)'));
$s->execute([$user['id']]); $lista = $s->fetchAll();
?>
<div class="page-top"><div class="container"><h1>Favoritos</h1><p><?= count($lista) ?> produto(s) guardado(s)</p></div></div>
<section style="padding-top:40px"><div class="container">
  <?php conta_nav('favoritos'); ?>
  <?php if (!$lista): ?>
    <div class="empty">Ainda não tens favoritos.<br><br><a href="<?= url('loja.php') ?>" class="btn">Explorar a loja</a></div>
  <?php else: ?>
    <div class="grid"><?php foreach ($lista as $i => $p): $delay = ($i % 4) * .1; include 'includes/card.php'; endforeach; ?></div>
  <?php endif; ?>
</div></section>
<?php require 'includes/footer.php'; ?>
