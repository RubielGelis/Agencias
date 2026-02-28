<?php
require_once 'config/db.php';

try {
    $sql = file_get_contents(__DIR__ . '/database.sql');

    // Ejecutar múltiples sentencias SQL
    $pdo->exec($sql);

    echo "¡Tablas creadas y datos de prueba insertados exitosamente!\n";

    // Verificar creación
    $tables = $pdo->query("SELECT table_name FROM information_schema.tables WHERE table_schema='public' AND table_type='BASE TABLE'")->fetchAll(PDO::FETCH_COLUMN);
    echo "Tablas en la base de datos:\n";
    foreach ($tables as $table) {
        echo "- $table\n";
    }

}
catch (PDOException $e) {
    echo "Error al ejecutar SQL: " . $e->getMessage() . "\n";
}
?>
