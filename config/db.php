<?php
$host = '127.0.0.1';
$db = 'agencias_db'; // Conectamos a 'agencias_db'
$user = 'postgres';
$pass = '111985';
$port = "5432";

try {
    $pdo = new PDO("pgsql:host=$host;port=$port;dbname=$db;user=$user;password=$pass");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
// echo "Conexión exitosa a PostgreSQL"; // Comentado para no ensuciar outputs
}
catch (PDOException $e) {
    if (strpos($e->getMessage(), 'password authentication failed') !== false) {
        die("Error de autenticación: La contraseña es incorrecta. Por favor edita config/db.php con la correcta.\n");
    }
    die("Error de conexión: " . $e->getMessage() . "\n");
}
?>
