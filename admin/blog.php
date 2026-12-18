<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();
$id = (int)($_GET['id'] ?? 0); $novo = isset($_GET['novo']);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $acao = $_POST['acao'] ?? ''; $pid = (int)($_POST['id'] ?? 0);
    if ($acao === 'apagar') { db()->prepare('DELETE FROM posts WHERE id = ?')->execute([$pid]); flash('success', 'Artigo apagado.'); redirect('admin/blog.php'); }
    if ($acao === 'toggle') { db()->prepare('UPDATE posts SET publicado = 1 - publicado WHERE id = ?')->execute([$pid]); redirect('admin/blog.php'); }
    if ($acao === 'guardar') {
        $tit = trim($_POST['titulo'] ?? ''); $res = trim($_POST['resumo'] ?? ''); $con = trim($_POST['conteudo'] ?? ''); $pub = isset($_POST['publicado']) ? 1 : 0;
        if (mb_strlen($tit) < 3 || mb_strlen($con) < 10) { flash('error', 'Preenche o título e o conteúdo.'); redirect('admin/blog.php?' . ($pid ? "id=$pid" : 'novo=1')); }
        $slug = slugify($tit);
        try {
            if ($pid) db()->prepare('UPDATE posts SET titulo=?, slug=?, resumo=?, conteudo=?, publicado=? WHERE id=?')->execute([$tit, $slug, mb_substr($res, 0, 300), $con, $pub, $pid]);
            else db()->prepare('INSERT INTO posts (titulo, slug, resumo, conteudo, publicado) VALUES (?,?,?,?,?)')->execute([$tit, $slug, mb_substr($res, 0, 300), $con, $pub]);
            flash('success', 'Artigo guardado.'); redirect('admin/blog.php');
        } catch (PDOException $ex) { flash('error', 'Já existe um artigo com um título semelhante.'); redirect('admin/blog.php?' . ($pid ? "id=$pid" : 'novo=1')); }
    }
}
$pageTitle = 'Blog'; $active = 'blog';
require __DIR__ . '/includes/header.php';

if ($id || $novo):
  $p = ['id' => 0, 'titulo' => '', 'resumo' => '', 'conteudo' => '', 'publicado' => 1];
  if ($id) { $s = db()->prepare('SELECT * FROM posts WHERE id = ?'); $s->execute([$id]); $p = $s->fetch() ?: $p; }
?>
<div class="top-row"><h1><?= $p['id'] ? 'Editar artigo' : 'Novo artigo' ?></h1><a class="btn ghost small" href="<?= url('admin/blog.php') ?>">← Voltar</a></div>
<div class="panel"><form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="guardar"><input type="hidden" name="id" value="<?= (int)$p['id'] ?>">
  <div class="field"><label>Título</label><input name="titulo" required value="<?= e($p['titulo']) ?>"></div>
  <div class="field"><label>Resumo (aparece na lista)</label><input name="resumo" maxlength="300" value="<?= e($p['resumo']) ?>"></div>
  <div class="field"><label>Conteúdo</label><textarea name="conteudo" required style="min-height:260px"><?= e($p['conteudo']) ?></textarea></div>
  <div class="checks"><label><input type="checkbox" name="publicado" <?= $p['publicado'] ? 'checked' : '' ?>> Publicado</label></div>
  <button class="btn">Guardar artigo</button>
</form></div>
<?php else: $rows = db()->query('SELECT * FROM posts ORDER BY criado_em DESC')->fetchAll(); ?>
<div class="top-row"><div><h1>Blog</h1><p class="sub" style="margin:0"><?= count($rows) ?> artigo(s)</p></div><a class="btn" href="<?= url('admin/blog.php?novo=1') ?>">+ Novo artigo</a></div>
<div class="table-wrap"><table><thead><tr><th>Título</th><th>Data</th><th>Publicado</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
  <td><strong><?= e($r['titulo']) ?></strong></td><td><?= date('d/m/Y', strtotime($r['criado_em'])) ?></td>
  <td><span class="status <?= $r['publicado'] ? 'sim' : 'nao' ?>"><?= $r['publicado'] ? 'Sim' : 'Não' ?></span></td>
  <td><div class="actions">
    <a class="btn small ghost" href="<?= url('admin/blog.php?id=' . $r['id']) ?>">Editar</a>
    <form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="toggle"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn small ghost"><?= $r['publicado'] ? 'Ocultar' : 'Publicar' ?></button></form>
    <form method="post" data-confirm="Apagar este artigo?"><?= csrf_field() ?><input type="hidden" name="acao" value="apagar"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn small danger">Apagar</button></form>
  </div></td>
</tr><?php endforeach; if (!$rows): ?><tr><td colspan="4" style="color:var(--muted)">Sem artigos.</td></tr><?php endif; ?></tbody></table></div>
<?php endif; ?>
<?php require __DIR__ . '/includes/footer.php'; ?>
