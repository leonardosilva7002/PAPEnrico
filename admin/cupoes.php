<?php
require_once __DIR__ . '/../includes/functions.php';
require_admin();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    $acao = $_POST['acao'] ?? ''; $id = (int)($_POST['id'] ?? 0);
    try {
        if ($acao === 'criar') {
            $codigo = strtoupper(preg_replace('/[^A-Za-z0-9_-]/', '', $_POST['codigo'] ?? ''));
            $tipo = ($_POST['tipo'] ?? '') === 'fixo' ? 'fixo' : 'percentagem';
            $valor = (float)str_replace(',', '.', $_POST['valor'] ?? '0');
            $min = (float)str_replace(',', '.', $_POST['minimo'] ?? '0');
            $usos = ($_POST['usos_max'] ?? '') !== '' ? max(1, (int)$_POST['usos_max']) : null;
            $val = preg_match('/^\d{4}-\d{2}-\d{2}$/', $_POST['validade'] ?? '') ? $_POST['validade'] : null;
            if (strlen($codigo) < 3) throw new RuntimeException('O código precisa de pelo menos 3 caracteres (letras e números).');
            if ($valor <= 0) throw new RuntimeException('O valor tem de ser maior que 0.');
            if ($tipo === 'percentagem' && $valor > 100) throw new RuntimeException('A percentagem não pode ser superior a 100.');
            db()->prepare('INSERT INTO cupoes (codigo, tipo, valor, minimo, usos_max, validade) VALUES (?,?,?,?,?,?)')->execute([$codigo, $tipo, $valor, max(0, $min), $usos, $val]);
            flash('success', 'Cupão criado.');
        } elseif ($acao === 'toggle') {
            db()->prepare('UPDATE cupoes SET ativo = 1 - ativo WHERE id = ?')->execute([$id]);
            flash('success', 'Estado do cupão atualizado.');
        } elseif ($acao === 'apagar') {
            db()->prepare('DELETE FROM cupoes WHERE id = ?')->execute([$id]);
            flash('success', 'Cupão apagado.');
        }
    } catch (PDOException $ex) {
        flash('error', 'Já existe um cupão com esse código.');
    } catch (RuntimeException $ex) {
        flash('error', $ex->getMessage());
    }
    redirect('admin/cupoes.php');
}
$pageTitle = 'Cupões'; $active = 'cupoes';
require __DIR__ . '/includes/header.php';
$rows = db()->query('SELECT * FROM cupoes ORDER BY id DESC')->fetchAll();
?>
<h1>Cupões</h1><p class="sub">Códigos de desconto usados no carrinho</p>
<div class="panel"><h3>Novo cupão</h3>
  <form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="criar">
    <div class="row2">
      <div class="field"><label>Código</label><input name="codigo" required maxlength="30" placeholder="EX: VERAO15"></div>
      <div class="field"><label>Tipo</label><select name="tipo"><option value="percentagem">Percentagem (%)</option><option value="fixo">Valor fixo (€)</option></select></div>
    </div>
    <div class="row2">
      <div class="field"><label>Valor</label><input name="valor" required inputmode="decimal" placeholder="10"></div>
      <div class="field"><label>Compra mínima (€)</label><input name="minimo" inputmode="decimal" value="0"></div>
    </div>
    <div class="row2">
      <div class="field"><label>Máx. de utilizações (vazio = ilimitado)</label><input name="usos_max" type="number" min="1"></div>
      <div class="field"><label>Validade (opcional)</label><input name="validade" type="date"></div>
    </div>
    <button class="btn">Criar cupão</button>
  </form></div>
<div class="table-wrap"><table><thead><tr><th>Código</th><th>Desconto</th><th>Mínimo</th><th>Usos</th><th>Validade</th><th>Ativo</th><th></th></tr></thead><tbody>
<?php foreach ($rows as $r): $exp = $r['validade'] && $r['validade'] < date('Y-m-d'); ?><tr>
  <td><strong><?= e($r['codigo']) ?></strong></td>
  <td><?= $r['tipo'] === 'percentagem' ? (float)$r['valor'] . '%' : money($r['valor']) ?></td>
  <td><?= money($r['minimo']) ?></td>
  <td><?= (int)$r['usos'] ?><?= $r['usos_max'] !== null ? ' / ' . (int)$r['usos_max'] : '' ?></td>
  <td><?= $r['validade'] ? date('d/m/Y', strtotime($r['validade'])) . ($exp ? ' <span class="status nao">expirado</span>' : '') : '—' ?></td>
  <td><span class="status <?= $r['ativo'] ? 'sim' : 'nao' ?>"><?= $r['ativo'] ? 'Sim' : 'Não' ?></span></td>
  <td><div class="actions">
    <form method="post"><?= csrf_field() ?><input type="hidden" name="acao" value="toggle"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn small ghost"><?= $r['ativo'] ? 'Desativar' : 'Ativar' ?></button></form>
    <form method="post" data-confirm="Apagar este cupão?"><?= csrf_field() ?><input type="hidden" name="acao" value="apagar"><input type="hidden" name="id" value="<?= $r['id'] ?>"><button class="btn small danger">Apagar</button></form>
  </div></td>
</tr><?php endforeach; if (!$rows): ?><tr><td colspan="7" style="color:var(--muted)">Ainda sem cupões.</td></tr><?php endif; ?></tbody></table></div>
<?php require __DIR__ . '/includes/footer.php'; ?>
