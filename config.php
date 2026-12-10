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
