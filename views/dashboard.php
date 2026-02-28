<?php
if (!isset($_SESSION['user_id'])) {
    header('Location: login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Agencia de Viajes</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; background-color: #f4f7f6; }
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }
        .sidebar {
            width: 250px;
            background-color: #2c3e50;
            color: #ecf0f1;
            padding-top: 20px;
            display: flex;
            flex-direction: column;
        }
        .sidebar-header {
            text-align: center;
            padding: 20px;
            border-bottom: 1px solid #34495e;
        }
        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin-top: 20px;
        }
        .sidebar-menu li a {
            display: block;
            padding: 15px 25px;
            color: #ecf0f1;
            text-decoration: none;
            transition: background 0.3s;
        }
        .sidebar-menu li a:hover {
            background-color: #34495e;
        }
        .sidebar-footer {
            margin-top: auto;
            padding: 20px;
            border-top: 1px solid #34495e;
        }
        .main-content {
            flex: 1;
            padding: 40px;
        }
        .card-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-top: 30px;
        }
        .card {
            background: #fff;
            padding: 30px;
            border-radius: 8px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            text-align: center;
            transition: transform 0.3s;
        }
        .card:hover {
            transform: translateY(-5px);
        }
        .card h3 {
            margin-top: 0;
            color: #2c3e50;
        }
        .card p {
            color: #7f8c8d;
        }
        .btn-logout {
            display: block;
            width: 100%;
            padding: 10px;
            background-color: #e74c3c;
            color: white;
            text-align: center;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            text-decoration: none;
        }
        .btn-logout:hover {
            background-color: #c0392b;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <!-- Sidebar -->
        <aside class="sidebar">
            <div class="sidebar-header">
                <h3>Agencia Admin</h3>
                <p>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?></p>
            </div>
            <ul class="sidebar-menu">
                <li><a href="dashboard.php">🏠 Inicio</a></li>
                <li><a href="#">📂 Maestros</a></li>
                <li><a href="#">🔄 Procesos</a></li>
                <li><a href="#">⚙️ Configuración</a></li>
            </ul>
            <div class="sidebar-footer">
                <a href="logout.php" class="btn-logout">Cerrar Sesión</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="main-content">
            <h1>Panel de Control</h1>
            <p>Seleccione una opción del menú para comenzar.</p>

            <div class="card-grid">
                <div class="card">
                    <h3>📂 Maestros</h3>
                    <p>Gestionar Destinos, Usuarios y Clientes.</p>
                </div>
                <div class="card">
                    <h3>🔄 Procesos</h3>
                    <p>Gestionar Reservas y Pagos.</p>
                </div>
                <div class="card">
                    <h3>⚙️ Configuración</h3>
                    <p>Ajustes del Sistema y Preferencias.</p>
                </div>
            </div>
        </main>
    </div>
</body>
</html>
