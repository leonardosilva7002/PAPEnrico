<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

$id = (int)($_GET['id'] ?? $_POST['id'] ?? 0);
$p  = ['nome' => '', 'descricao' => '', 'preco' => '', 'categoria_id' => '', 'ativo' => 1, 'destaque' => 0];
if ($id) {
    $s = db()->prepare('SELECT * FROM produtos WHERE id = ?'); $s->execute([$id]);
    $p = $s->fetch();
    if (!$p) { flash('error', 'Produto não encontrado.'); redirect('admin/produtos.php'); }
}
$cats = db()->query('SELECT * FROM categorias ORDER BY nome')->fetchAll();
$tamanhosPadrao = ['XS', 'S', 'M', 'L', 'XL', 'XXL', 'Único'];
$erros = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $d = [
        'nome'         => trim($_POST['nome'] ?? ''),
        'descricao'    => trim($_POST['descricao'] ?? ''),
        'preco'        => str_replace(',', '.', trim($_POST['preco'] ?? '')),
        'categoria_id' => (int)($_POST['categoria_id'] ?? 0) ?: null,
        'ativo'        => isset($_POST['ativo']) ? 1 : 0,
        'destaque'     => isset($_POST['destaque']) ? 1 : 0,
    ];
    if (mb_strlen($d['nome']) < 2) $erros[] = 'Indica o nome do produto.';
    if (!is_numeric($d['preco']) || $d['preco'] < 0) $erros[] = 'Preço inválido.';

    $stocks = [];
    foreach ($tamanhosPadrao as $t) {
        $v = trim($_POST['stock'][$t] ?? '');
        if ($v !== '' && (!ctype_digit($v))) $erros[] = "Stock inválido no tamanho $t.";
        elseif ($v !== '') $stocks[$t] = (int)$v;
    }
    if (!$stocks) $erros[] = 'Define o stock de pelo menos um tamanho.';

    $novas = files_list('imagens'); $guardadas = [];
    if (!$erros) {
        $pdo = db();
        try {
            // 1) guarda os ficheiros na pasta /uploads/produtos/ (se falhar, nada é gravado na BD)
            foreach ($novas as $f) $guardadas[] = guardar_imagem($f);

            $pdo->beginTransaction();
            if ($id) {
                $pdo->prepare('UPDATE produtos SET categoria_id=?, nome=?, descricao=?, preco=?, ativo=?, destaque=? WHERE id=?')
                    ->execute([$d['categoria_id'], $d['nome'], $d['descricao'], $d['preco'], $d['ativo'], $d['destaque'], $id]);
            } else {
                $pdo->prepare('INSERT INTO produtos (categoria_id, nome, descricao, preco, ativo, destaque) VALUES (?,?,?,?,?,?)')
                    ->execute([$d['categoria_id'], $d['nome'], $d['descricao'], $d['preco'], $d['ativo'], $d['destaque']]);
                $id = (int)$pdo->lastInsertId();
            }

            // 2) stock por tamanho
            $pdo->prepare('DELETE FROM produto_tamanhos WHERE produto_id = ?')->execute([$id]);
            $ins = $pdo->prepare('INSERT INTO produto_tamanhos (produto_id, tamanho, stock) VALUES (?,?,?)');
            foreach ($stocks as $t => $q) $ins->execute([$id, $t, $q]);

            // 3) remover imagens marcadas
            $apagarFicheiros = [];
            foreach ((array)($_POST['remover'] ?? []) as $imgId) {
                $q = $pdo->prepare('SELECT ficheiro FROM produto_imagens WHERE id = ? AND produto_id = ?');
                $q->execute([(int)$imgId, $id]);
                if ($fn = $q->fetchColumn()) {
                    $pdo->prepare('DELETE FROM produto_imagens WHERE id = ?')->execute([(int)$imgId]);
                    $apagarFicheiros[] = $fn;
                }
            }

            // 4) guardar o NOME dos novos ficheiros na base de dados
            $insImg = $pdo->prepare('INSERT INTO produto_imagens (produto_id, ficheiro, principal) VALUES (?,?,0)');
            foreach ($guardadas as $fn) $insImg->execute([$id, $fn]);

            // 5) imagem principal (se nenhuma estiver marcada, a primeira passa a principal)
            $principal = $_POST['principal'] ?? '';
            if (!ctype_digit($principal)) {
                $q = $pdo->prepare('SELECT COUNT(*) FROM produto_imagens WHERE produto_id = ? AND principal = 1'); $q->execute([$id]);
                if (!$q->fetchColumn()) {
                    $q = $pdo->prepare('SELECT id FROM produto_imagens WHERE produto_id = ? ORDER BY id LIMIT 1'); $q->execute([$id]);
                    $principal = (string)($q->fetchColumn() ?: '');
                }
            }
            if (ctype_digit($principal)) {
                $pdo->prepare('UPDATE produto_imagens SET principal = 0 WHERE produto_id = ?')->execute([$id]);
                $pdo->prepare('UPDATE produto_imagens SET principal = 1 WHERE id = ? AND produto_id = ?')->execute([(int)$principal, $id]);
            }
            $pdo->commit();
            foreach ($apagarFicheiros as $fn) apagar_imagem($fn);     // só apaga do disco depois do commit
            flash('success', 'Produto guardado.');
            redirect('admin/produto_form.php?id=' . $id);
        } catch (Throwable $ex) {
            if (isset($pdo) && $pdo->inTransaction()) $pdo->rollBack();
            foreach ($guardadas as $fn) apagar_imagem($fn);            // limpa ficheiros órfãos
            $erros[] = $ex instanceof RuntimeException ? $ex->getMessage() : 'Erro ao guardar o produto.';
        }
    }
    $p = array_merge($p, $d);
}

$imgs = []; $stk = [];
if ($id) {
    $s = db()->prepare('SELECT * FROM produto_imagens WHERE produto_id = ? ORDER BY principal DESC, id'); $s->execute([$id]); $imgs = $s->fetchAll();
    $s = db()->prepare('SELECT tamanho, stock FROM produto_tamanhos WHERE produto_id = ?'); $s->execute([$id]); $stk = $s->fetchAll(PDO::FETCH_KEY_PAIR);
}
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $erros) $stk = array_map('intval', array_filter($_POST['stock'] ?? [], 'strlen'));

$pageTitle = $id ? 'Editar produto' : 'Novo produto'; $active = 'produtos';
require __DIR__ . '/includes/header.php';
?>
<div class="top-row"><div><h1><?= $id ? 'Editar produto' : 'Novo produto' ?></h1></div><a class="btn ghost small" href="<?= url('admin/produtos.php') ?>">← Voltar</a></div>
<?php foreach ($erros as $er): ?><div class="flash error" style="animation:none;margin-bottom:10px"><?= e($er) ?></div><?php endforeach; ?>

<form method="post" enctype="multipart/form-data"><?= csrf_field() ?><input type="hidden" name="id" value="<?= $id ?>">
  <div class="panel"><h3>Informação</h3>
    <div class="field"><label>Nome</label><input name="nome" required value="<?= e($p['nome']) ?>"></div>
    <div class="row2">
      <div class="field"><label>Preço (€)</label><input name="preco" required inputmode="decimal" value="<?= e($p['preco']) ?>"></div>
      <div class="field"><label>Categoria</label><select name="categoria_id"><option value="">— Sem categoria —</option>
        <?php foreach ($cats as $c): ?><option value="<?= $c['id'] ?>" <?= (int)$p['categoria_id'] === (int)$c['id'] ? 'selected' : '' ?>><?= e($c['nome']) ?></option><?php endforeach; ?></select></div>
    </div>
    <div class="field"><label>Descrição</label><textarea name="descricao"><?= e($p['descricao']) ?></textarea></div>
    <div class="checks">
      <label><input type="checkbox" name="ativo" <?= $p['ativo'] ? 'checked' : '' ?>> Visível na loja</label>
      <label><input type="checkbox" name="destaque" <?= $p['destaque'] ? 'checked' : '' ?>> Mostrar em destaque na página inicial</label>
    </div>
  </div>

  <div class="panel"><h3>Stock por tamanho</h3>
    <p class="sub" style="margin-bottom:16px">Deixa vazio os tamanhos que não existem. Usa 0 para esgotado.</p>
    <div class="sizes-grid">
      <?php foreach ($tamanhosPadrao as $t): ?>
        <div class="field"><label><?= e($t) ?></label><input type="number" min="0" name="stock[<?= e($t) ?>]" value="<?= isset($stk[$t]) ? (int)$stk[$t] : '' ?>"></div>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="panel"><h3>Imagens</h3>
    <?php if ($imgs): ?>
    <div class="img-grid">
      <?php foreach ($imgs as $im): ?>
        <div class="img-item"><img src="<?= e(img_url($im['ficheiro'])) ?>" alt="">
          <div>
            <label><input type="radio" name="principal" value="<?= $im['id'] ?>" <?= $im['principal'] ? 'checked' : '' ?>> Principal</label>
            <label><input type="checkbox" name="remover[]" value="<?= $im['id'] ?>"> Remover</label>
          </div></div>
      <?php endforeach; ?>
    </div>
    <?php endif; ?>
    <label class="drop" for="imagens">📁 Clica ou arrasta imagens para aqui<br><small>JPG, PNG ou WEBP · máx. 5 MB cada · guardadas em <code>uploads/produtos/</code></small>
      <input type="file" id="imagens" name="imagens[]" accept="image/jpeg,image/png,image/webp" multiple></label>
    <div class="previews"></div>
  </div>
  <button class="btn">Guardar produto</button>
</form>
<?php require __DIR__ . '/includes/footer.php'; ?>
