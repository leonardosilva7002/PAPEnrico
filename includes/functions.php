<?php
require_once __DIR__ . '/../config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params(['httponly' => true, 'samesite' => 'Lax', 'path' => '/']);
    session_start();
}

/* ---------- Base de dados ---------- */
function db(): PDO {
    static $pdo = null;
    if ($pdo === null) {
        try {
            $pdo = new PDO('mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4', DB_USER, DB_PASS, [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]);
        } catch (PDOException $e) {
            die('Erro de ligação à base de dados: ' . e($e->getMessage()) . '<br>Verifica se o MySQL está ligado no XAMPP, se a base "' . e(DB_NAME) . '" foi importada e os dados do config.php.');
        }
    }
    return $pdo;
}

/* ---------- Utilitários ---------- */
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function url(string $path = ''): string { return BASE_URL . '/' . ltrim($path, '/'); }
function redirect(string $path): never { header('Location: ' . (str_starts_with($path, 'http') || str_starts_with($path, '/') ? $path : url($path))); exit; }
function money($v): string { return number_format((float)$v, 2, ',', '.') . ' €'; }
function img_url(?string $file): ?string { return $file ? UPLOAD_URL . rawurlencode($file) : null; }

function flash(string $type, string $msg): void { $_SESSION['flash'][] = ['t' => $type, 'm' => $msg]; }
function get_flash(): array { $f = $_SESSION['flash'] ?? []; unset($_SESSION['flash']); return $f; }

/* ---------- CSRF ---------- */
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function csrf_field(): string { return '<input type="hidden" name="csrf" value="' . csrf_token() . '">'; }
function csrf_check(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        die('Pedido inválido (CSRF). Volta atrás e tenta de novo.');
    }
}

/* ---------- Autenticação: UTILIZADOR ---------- */
function user_id(): ?int { return $_SESSION['user_id'] ?? null; }
function current_user(): ?array {
    if (!user_id()) return null;
    $s = db()->prepare('SELECT id, nome, email, telefone FROM utilizadores WHERE id = ? AND ativo = 1');
    $s->execute([user_id()]);
    return $s->fetch() ?: null;
}
function require_login(): void {
    if (!user_id()) {
        flash('info', 'Precisas de iniciar sessão para continuar.');
        redirect('login.php?next=' . urlencode($_SERVER['REQUEST_URI']));
    }
}

/* ---------- Autenticação: ADMIN (completamente separada) ---------- */
function admin_id(): ?int { return $_SESSION['admin_id'] ?? null; }
function require_admin(): void {
    if (!admin_id()) redirect('admin/login.php');
    $s = db()->prepare('SELECT id FROM admins WHERE id = ?');
    $s->execute([admin_id()]);
    if (!$s->fetch()) { unset($_SESSION['admin_id']); redirect('admin/login.php'); }
}

/* ---------- Carrinho (guardado em sessão) ---------- */
function cart(): array { return $_SESSION['cart'] ?? []; }
function cart_count(): int { return array_sum(cart()); }

function cart_add(int $pid, string $size, int $qty): array {
    $s = db()->prepare('SELECT p.ativo, t.stock FROM produtos p JOIN produto_tamanhos t ON t.produto_id = p.id WHERE p.id = ? AND t.tamanho = ?');
    $s->execute([$pid, $size]);
    $row = $s->fetch();
    if (!$row || !$row['ativo']) return [false, 'Produto indisponível.'];
    $key = $pid . '|' . $size;
    $new = ($_SESSION['cart'][$key] ?? 0) + max(1, $qty);
    if ($new > $row['stock']) {
        return [false, $row['stock'] > 0 ? 'Só existem ' . $row['stock'] . ' unidades neste tamanho.' : 'Tamanho esgotado.'];
    }
    $_SESSION['cart'][$key] = $new;
    return [true, 'Adicionado ao carrinho!'];
}

function cart_items(): array {
    $items = [];
    foreach (cart() as $key => $qty) {
        [$pid, $size] = explode('|', $key, 2);
        $s = db()->prepare(
            'SELECT p.id, p.nome, p.preco, t.stock,
               (SELECT ficheiro FROM produto_imagens WHERE produto_id = p.id ORDER BY principal DESC, id ASC LIMIT 1) AS imagem
             FROM produtos p JOIN produto_tamanhos t ON t.produto_id = p.id
             WHERE p.id = ? AND t.tamanho = ? AND p.ativo = 1');
        $s->execute([(int)$pid, $size]);
        $r = $s->fetch();
        if (!$r) { unset($_SESSION['cart'][$key]); continue; }
        $r['tamanho']  = $size;
        $r['qty']      = (int)$qty;
        $r['key']      = $key;
        $r['subtotal'] = $r['preco'] * $qty;
        $items[] = $r;
    }
    return $items;
}
function cart_subtotal(array $items): float { return array_sum(array_column($items, 'subtotal')); }
function cart_shipping(float $subtotal): float { return ($subtotal <= 0 || $subtotal >= PORTES_GRATIS_ACIMA) ? 0.0 : PORTES; }

/* ---------- Upload de imagens ---------- */
function guardar_imagem(array $file): string {
    if ($file['error'] !== UPLOAD_ERR_OK) throw new RuntimeException('Erro no upload da imagem.');
    if ($file['size'] > MAX_IMG_SIZE) throw new RuntimeException('A imagem excede 5 MB.');
    $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
    $ext  = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'][$mime] ?? null;
    if (!$ext) throw new RuntimeException('Formato inválido. Usa JPG, PNG ou WEBP.');
    if (!is_dir(UPLOAD_DIR)) mkdir(UPLOAD_DIR, 0775, true);
    $nome = bin2hex(random_bytes(10)) . '.' . $ext;    // nome seguro e único
    if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $nome)) throw new RuntimeException('Não foi possível guardar a imagem.');
    return $nome;                                       // este nome vai para a BD
}
function apagar_imagem(string $ficheiro): void {
    $path = UPLOAD_DIR . basename($ficheiro);
    if (is_file($path)) @unlink($path);
}
/* Converte $_FILES['x'] (multiple) numa lista de ficheiros */
function files_list(string $field): array {
    $out = [];
    if (empty($_FILES[$field]['name'])) return $out;
    $f = $_FILES[$field];
    if (!is_array($f['name'])) return [$f];
    foreach ($f['name'] as $i => $n) {
        if ($f['error'][$i] === UPLOAD_ERR_NO_FILE) continue;
        $out[] = ['name' => $n, 'type' => $f['type'][$i], 'tmp_name' => $f['tmp_name'][$i], 'error' => $f['error'][$i], 'size' => $f['size'][$i]];
    }
    return $out;
}

function slugify(string $t): string {
    $t = iconv('UTF-8', 'ASCII//TRANSLIT//IGNORE', $t) ?: $t;
    return trim(preg_replace('/[^a-z0-9]+/', '-', strtolower($t)), '-') ?: 'categoria';
}

/* ---------- Query base de produtos (com imagem principal, categoria e stock total) ---------- */
function produtos_sql(string $where = '1=1', string $order = 'p.criado_em DESC', string $limit = ''): string {
    return "SELECT p.*, c.nome AS categoria, c.slug AS cat_slug,
              (SELECT ficheiro FROM produto_imagens WHERE produto_id = p.id ORDER BY principal DESC, id ASC LIMIT 1) AS imagem,
              (SELECT COALESCE(SUM(stock),0) FROM produto_tamanhos WHERE produto_id = p.id) AS stock_total
            FROM produtos p LEFT JOIN categorias c ON c.id = p.categoria_id
            WHERE p.ativo = 1 AND ($where) ORDER BY $order $limit";
}

/* =====================================================
   EXPANSÃO: cupões, totais, favoritos, moradas
   ===================================================== */

/* Valida um código de cupão para um subtotal. Devolve [cupão|null, mensagem de erro] */
function cupao_validar(string $codigo, float $sub): array {
    $s = db()->prepare('SELECT * FROM cupoes WHERE codigo = ?');
    $s->execute([strtoupper(trim($codigo))]);
    $c = $s->fetch();
    if (!$c || !$c['ativo'])                                   return [null, 'Cupão inválido.'];
    if ($c['validade'] && $c['validade'] < date('Y-m-d'))      return [null, 'Este cupão já expirou.'];
    if ($c['usos_max'] !== null && $c['usos'] >= $c['usos_max']) return [null, 'Este cupão já atingiu o limite de utilizações.'];
    if ($sub < (float)$c['minimo'])                            return [null, 'Este cupão exige uma compra mínima de ' . money($c['minimo']) . '.'];
    return [$c, ''];
}
function cupao_desconto(array $c, float $sub): float {
    $d = $c['tipo'] === 'percentagem' ? $sub * $c['valor'] / 100 : (float)$c['valor'];
    return round(min($d, $sub), 2);
}

/* Totais do carrinho (já com o cupão guardado em sessão, se ainda for válido) */
function cart_totals(array $items): array {
    $sub = cart_subtotal($items); $ship = cart_shipping($sub);
    $cupao = null; $desc = 0.0;
    if (!empty($_SESSION['cupao'])) {
        [$cupao, $err] = cupao_validar($_SESSION['cupao'], $sub);
        if ($cupao) $desc = cupao_desconto($cupao, $sub); else unset($_SESSION['cupao']);
    }
    return ['sub' => $sub, 'ship' => $ship, 'cupao' => $cupao, 'desc' => $desc, 'total' => $sub - $desc + $ship];
}

/* ---------- Favoritos ---------- */
function favorito_ids(): array {
    static $ids = null;
    if ($ids === null) {
        $ids = [];
        if (user_id()) {
            $s = db()->prepare('SELECT produto_id FROM favoritos WHERE utilizador_id = ?');
            $s->execute([user_id()]);
            $ids = array_map('intval', $s->fetchAll(PDO::FETCH_COLUMN));
        }
    }
    return $ids;
}

/* ---------- Validação partilhada de moradas ---------- */
function validar_morada(array $v): array {
    $er = [];
    if (mb_strlen($v['nome']) < 2) $er[] = 'Indica o nome.';
    if (!preg_match('/^\+?[0-9 ]{9,15}$/', $v['telefone'])) $er[] = 'Telefone inválido.';
    if (mb_strlen($v['morada']) < 5) $er[] = 'Indica a morada.';
    if (!preg_match('/^\d{4}-\d{3}$/', $v['codigo_postal'])) $er[] = 'Código postal inválido (formato 0000-000).';
    if (mb_strlen($v['cidade']) < 2) $er[] = 'Indica a cidade.';
    return $er;
}

/* Navegação da área de cliente */
function conta_nav(string $ativo): void {
    $links = ['conta' => 'Encomendas', 'perfil' => 'Os meus dados', 'moradas' => 'Moradas', 'favoritos' => 'Favoritos'];
    echo '<div class="pills" style="margin-bottom:34px">';
    foreach ($links as $k => $l) echo '<a class="pill ' . ($ativo === $k ? 'active' : '') . '" href="' . e(url("$k.php")) . '">' . e($l) . '</a>';
    echo '<a class="pill" href="' . e(url('logout.php')) . '">Sair</a></div>';
}
