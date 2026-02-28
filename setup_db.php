<?php
require_once 'config/db.php';

try {
    // 1. Crear la base de datos si no existe
    $sql = "SELECT 1 FROM pg_database WHERE datname = 'agencias_db'";
    $stmt = $pdo->query($sql);

    if (!$stmt->fetchColumn()) {
        $pdo->exec("CREATE DATABASE agencias_db");
        echo "Base de datos 'agencias_db' creada exitosamente.\n";
    }
    else {
        echo "La base de datos 'agencias_db' ya existe.\n";
    }


}
catch (PDOException $e) {
    echo "Error al crear base de datos: " . $e->getMessage() . "\n";
}
?>
