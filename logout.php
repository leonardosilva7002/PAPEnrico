<?php
require_once 'includes/functions.php';
unset($_SESSION['user_id']);       // não termina a sessão de admin (se existir)
flash('info', 'Sessão terminada.');
redirect('index.php');
