<?php

// Configuración de errores
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Iniciar sesión
session_start();

// Rutas base
define('BASE_PATH', dirname(__DIR__));

// Requerir conexión y modelos
require_once BASE_PATH . '/config/db.php';
require_once BASE_PATH . '/src/models/Destination.php';

// Instanciar modelo
$destinationModel = new Destination($pdo);

// Obtener datos
$destinations = $destinationModel->getAll();

// Cargar vista
require_once BASE_PATH . '/views/home.php';
?>
