<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $id = (int)($_POST['id'] ?? 0);
    if (($_POST['acao'] ?? '') === 'apagar') {
        $f = db()->prepare('SELECT ficheiro FROM produto_imagens WHERE produto_id = ?'); $f->execute([$id]);
        foreach ($f->fetchAll(PDO::FETCH_COLUMN) as $file) apagar_imagem($file);   // apaga ficheiros da pasta
        db()->prepare('DELETE FROM produtos WHERE id = ?')->execute([$id]);
        flash('success', 'Produto apagado.');
    } elseif (($_POST['acao'] ?? '') === 'toggle') {
        db()->prepare('UPDATE produtos SET ativo = 1 - ativo WHERE id = ?')->execute([$id]);
        flash('success', 'Visibilidade atualizada.');
    }
    redirect('admin/produtos.php');
}

$pageTitle = 'Produtos'; $active = 'produtos';
require __DIR__ . '/includes/header.php';
$rows = db()->query("SELECT p.*, c.nome AS categoria,
  (SELECT ficheiro FROM produto_imagens WHERE produto_id = p.id ORDER BY principal DESC, id ASC LIMIT 1) AS imagem,
  (SELECT COALESCE(SUM(stock),0) FROM produto_tamanhos WHERE produto_id = p.id) AS stock_total
  FROM produtos p LEFT JOIN categorias c ON c.id = p.categoria_id ORDER BY p.criado_em DESC")->fetchAll();
?>
<div class="top-row"><div><h1>Produtos</h1><p class="sub" style="margin:0"><?= count($rows) ?> produto(s)</p></div>
  <a class="btn" href="<?= url('admin/produto_form.php') ?>">+ Novo produto</a></div>
<div class="table-wrap"><table>
  <thead><tr><th></th><th>Nome</th><th>Categoria</th><th>Preço</th><th>Stock</th><th>Visível</th><th></th></tr></thead><tbody>
  <?php foreach ($rows as $r): ?>
  <tr>
    <td><div class="t-img"><?php if ($r['imagem']): ?><img src="<?= e(img_url($r['imagem'])) ?>" alt=""><?php else: ?><div class="ph"><?= e(mb_strtoupper(mb_substr($r['nome'], 0, 1))) ?></div><?php endif; ?></div></td>
    <td><strong><?= e($r['nome']) ?></strong><?= $r['destaque'] ? ' <span class="status">destaque</span>' : '' ?></td>
    <td><?= e($r['categoria'] ?? '—') ?></td><td><?= money($r['preco']) ?></td><td><?= (int)$r['stock_total'] ?></td>
    <td><span class="status <?= $r['ativo'] ? 'sim' : 'nao' ?>"><?= $r['ativo'] ? 'Sim' : 'Não' ?></span></td>
    <td><div class="actions">
      <a class="btn small ghost" href="<?= url('admin/produto_form.php?id=' . $r['id']) ?>">Editar</a>
      <form method="post"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="acao" value="toggle"><button class="btn small ghost"><?= $r['ativo'] ? 'Ocultar' : 'Mostrar' ?></button></form>
      <form method="post" data-confirm="Apagar este produto e as suas imagens?"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $r['id'] ?>"><input type="hidden" name="acao" value="apagar"><button class="btn small danger">Apagar</button></form>
    </div></td>
  </tr>
  <?php endforeach; if (!$rows): ?><tr><td colspan="7" style="color:var(--muted)">Ainda não há produtos.</td></tr><?php endif; ?>
</tbody></table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
