<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Agencia de Viajes - Explora el Mundo</title>
    <link rel="stylesheet" href="css/style.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Poppins', sans-serif; }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <nav>
                <a href="index.php" class="logo">✈️ TuViaje</a>
                <ul class="nav-links">
                    <li><a href="index.php">Inicio</a></li>
                    <li><a href="#">Destinos</a></li>
                    <li><a href="#">Ofertas</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <li><span>Bienvenido, <?php echo htmlspecialchars($_SESSION['user_name']); ?></span></li>
                        <li><a href="logout.php">Cerrar Sesión</a></li>
                    <?php
else: ?>
                        <li><a href="login.php" class="btn-login">Login</a></li>
                        <li><a href="register.php">Registrarse</a></li>
                    <?php
endif; ?>
                </ul>
            </nav>
        </div>
    </header>

    <section class="hero">
        <div class="container">
            <h1>Descubre tu próxima aventura</h1>
            <p>Los mejores destinos a los mejores precios</p>
        </div>
    </section>

    <main class="container">
        <h2 class="section-title">Destinos Destacados</h2>
        
        <div class="destinations-grid">
            <?php if (empty($destinations)): ?>
                <p style="text-align: center; width: 100%;">No hay destinos disponibles en este momento.</p>
            <?php
else: ?>
                <?php foreach ($destinations as $dest): ?>
                    <div class="destination-card">
                        <img src="<?php echo htmlspecialchars($dest['image_url']); ?>" alt="<?php echo htmlspecialchars($dest['title']); ?>">
                        <div class="card-body">
                            <h3 class="card-title"><?php echo htmlspecialchars($dest['title']); ?></h3>
                            <p><?php echo htmlspecialchars(substr($dest['description'], 0, 100)) . '...'; ?></p>
                            <span class="card-price">$<?php echo number_format($dest['price'], 2); ?></span>
                            <a href="destination.php?id=<?php echo $dest['id']; ?>" class="btn btn-primary">Ver Detalles</a>
                        </div>
                    </div>
                <?php
    endforeach; ?>
            <?php
endif; ?>
        </div>
    </main>

    <footer>
        <div class="container">
            <p>&copy; <?php echo date('Y'); ?> Agencia de Viajes. Todos los derechos reservados.</p>
        </div>
    </footer>
</body>
</html>
