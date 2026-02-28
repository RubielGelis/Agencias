<?php
session_start();

// Verificar autenticación
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}

// Cargar vista
require_once dirname(__DIR__) . '/views/dashboard.php';
?>
