<?php
require_once 'config/db.php';
require_once 'src/models/User.php';

$userModel = new User($pdo);

// Check if user exists
$existingUser = $userModel->findByEmail('admin@example.com');

if (!$existingUser) {
    if ($userModel->create('Admin User', 'admin@example.com', 'password123', 'admin')) {
        echo "Usuario 'admin@example.com' creado con éxito.\n";
    }
    else {
        echo "Error al crear el usuario.\n";
    }
}
else {
    echo "El usuario 'admin@example.com' ya existe.\n";
}
?>
