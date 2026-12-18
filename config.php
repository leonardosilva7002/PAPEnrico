<?php
/* =====================================================
   CONFIGURAÇÃO - altera aqui o que for preciso
   ===================================================== */
define('DB_HOST', 'localhost');
define('DB_NAME', 'loja_streetwear');
define('DB_USER', 'root');
define('DB_PASS', '');          // XAMPP por defeito: sem password

define('SITE_NAME', 'ObscureCult');   // nome da loja
// BASE_URL é detetado automaticamente (funciona com qualquer nome de pasta dentro de htdocs).
// Só precisas de o escrever à mão se algo correr mal, ex.: define('BASE_URL', '/minha-pasta');
$__root = rtrim(str_replace('\\', '/', (string)realpath($_SERVER['DOCUMENT_ROOT'] ?? '')), '/');
$__dir  = rtrim(str_replace('\\', '/', (string)realpath(__DIR__)), '/');
define('BASE_URL', ($__root !== '' && stripos($__dir, $__root) === 0) ? substr($__dir, strlen($__root)) : '/loja');
unset($__root, $__dir);

define('UPLOAD_DIR', __DIR__ . '/uploads/produtos/');       // pasta física das imagens
define('UPLOAD_URL', BASE_URL . '/uploads/produtos/');      // URL das imagens
define('MAX_IMG_SIZE', 5 * 1024 * 1024);                    // 5 MB

define('PORTES', 4.90);               // custo de envio
define('PORTES_GRATIS_ACIMA', 80.00); // envio grátis acima deste valor

/* ---------- Dados da loja (usados em Contactos, Sobre e páginas legais) ---------- */
define('LOJA_EMAIL', 'geral@obscurecult.pt');
define('LOJA_TELEFONE', '+351 253 000 000');
define('LOJA_MORADA', 'Rua da Loja, 100, 4700-000 Braga');
define('LOJA_HORARIO', 'Segunda a Sexta: 10h00 – 19h00 · Sábado: 10h00 – 13h00');
define('LOJA_MAPA_LAT', 41.5518);     // coordenadas do mapa (OpenStreetMap)
define('LOJA_MAPA_LON', -8.4229);

/* Recuperar password: como o XAMPP não envia emails, em modo local o link aparece no ecrã.
   Em produção põe false (o link passa a ser enviado por email com mail()). */
define('RESET_MOSTRAR_LINK', true);
