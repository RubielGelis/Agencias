<?php
require_once 'config/db.php';

try {
    $stmt = $pdo->query("SELECT version()");
    $version = $stmt->fetchColumn();
    echo "¡Conexión Exitosa!\n";
    echo "Versión de PostgreSQL: " . $version . "\n";

    // Verificar si existe la BD del proyecto, si no, sugerir crearla
    $stmt = $pdo->query("SELECT 1 FROM pg_database WHERE datname = 'agencias_db'");
    if ($stmt->fetchColumn()) {
        echo "Base de datos 'agencias_db' encontrada.\n";
    }
    else {
        echo "Base de datos 'agencias_db' NO encontrada. Se debe crear.\n";
    }

}
catch (PDOException $e) {
    echo "Error en la consulta: " . $e->getMessage() . "\n";
}
?>
