<?php
session_start();

// Se usuário está autenticado, redireciona para dashboard
if (isset($_SESSION['usuario_id'])) {
    header('Location: dashboard.php');
    exit;
}

// Se não está autenticado, redireciona para login
header('Location: login.php');
exit;
?>
