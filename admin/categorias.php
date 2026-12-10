<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $acao = $_POST['acao'] ?? '';
    try {
        if ($acao === 'criar' || $acao === 'editar') {
            $nome = trim($_POST['nome'] ?? '');
            if (mb_strlen($nome) < 2) throw new RuntimeException('Indica um nome.');
            $slug = slugify($nome);
            if ($acao === 'criar') db()->prepare('INSERT INTO categorias (nome, slug) VALUES (?,?)')->execute([$nome, $slug]);
            else db()->prepare('UPDATE categorias SET nome = ?, slug = ? WHERE id = ?')->execute([$nome, $slug, (int)$_POST['id']]);
            flash('success', 'Categoria guardada.');
        } elseif ($acao === 'apagar') {
            db()->prepare('DELETE FROM categorias WHERE id = ?')->execute([(int)$_POST['id']]);
            flash('success', 'Categoria apagada (os produtos ficam sem categoria).');
        }
    } catch (PDOException $ex) {
        flash('error', 'Já existe uma categoria com esse nome.');
    } catch (RuntimeException $ex) {
        flash('error', $ex->getMessage());
    }
    redirect('admin/categorias.php');
}
$pageTitle = 'Categorias'; $active = 'categorias';
require __DIR__ . '/includes/header.php';
$rows = db()->query('SELECT c.*, (SELECT COUNT(*) FROM produtos WHERE categoria_id = c.id) AS total FROM categorias c ORDER BY nome')->fetchAll();
?>
<h1>Categorias</h1><p class="sub">Organiza os produtos da loja</p>
<div class="panel"><h3>Nova categoria</h3>
  <form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="acao" value="criar"><input name="nome" placeholder="Nome da categoria" required><button class="btn small">Adicionar</button></form></div>
<div class="table-wrap"><table><thead><tr><th>Nome</th><th>Produtos</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): ?><tr>
  <td><form method="post" class="inline-form"><?= csrf_field() ?><input type="hidden" name="acao" value="editar"><input type="hidden" name="id" value="<?= $r['id'] ?>"><input name="nome" value="<?= e($r['nome']) ?>" required><button class="btn small ghost">Guardar</button></form></td>
  <td><?= (int)$r['total'] ?></td>
  <td><form method="post" data-confirm="Apagar esta categoria?"><?= csrf_field() ?><input type="hidden" name="acao" value="apagar"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn small danger">Apagar</button></form></td>
</tr><?php endforeach; ?></tbody></table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
