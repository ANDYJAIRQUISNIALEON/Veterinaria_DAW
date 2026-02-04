<?php
require_once '../app/models/Mascota.php';
require_once '../app/models/Usuario.php';

// Obtener datos para el dashboard
$totalMascotas = Mascota::contarTotal();
$totalClientes = Usuario::contarTotal();
$ultimasMascotas = Mascota::obtenerTodas();
?>
<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Veterinaria</title>
    <link rel="stylesheet" href="/VETERINARIA_DAW/public/css/normalize.css">
    <link rel="stylesheet" href="/VETERINARIA_DAW/public/css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>

    <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/VETERINARIA_DAW/app/views/dashboard/dashboard-header.php'; ?>

    <div class="dashboard-container">

        <?php require_once $_SERVER['DOCUMENT_ROOT'] . '/VETERINARIA_DAW/app/views/dashboard/dashboard-sidebar.php'; ?>

        <!-- CONTENIDO PRINCIPAL -->
        <main class="dashboard-main">

            <div class="dashboard-welcome">
                <h2>Bienvenido, <?= htmlspecialchars($usuario['nombre']) ?></h2>
                <p>Gestiona toda la información de tu veterinaria desde aquí</p>
            </div>

            <!-- TARJETAS DE RESUMEN -->
            <div class="dashboard-cards">
                <div class="card">
                    <div class="card-icon">🐾</div>
                    <div class="card-info">
                        <h3><?= $totalMascotas ?></h3>
                        <p>Mascotas Registradas</p>
                    </div>
                </div>

                <div class="card">
                    <div class="card-icon">👥</div>
                    <div class="card-info">
                        <h3><?= $totalClientes ?></h3>
                        <p>Clientes Registrados</p>
                    </div>
                </div>

            </div>

            <!-- ACCIONES RÁPIDAS -->
            <div class="dashboard-section">
                <h3>Acciones Rápidas</h3>
                <div class="quick-actions">
                    <a href="/VETERINARIA_DAW/public/index.php?url=mascotas/crear" class="action-btn">
                        <span class="action-icon">➕</span>
                        <span>Registrar Mascota</span>
                    </a>
                    <a href="/VETERINARIA_DAW/public/index.php?url=clientes/crear" class="action-btn">
                        <span class="action-icon">➕</span>
                        <span>Nuevo Cliente</span>
                    </a>
                </div>
            </div>
        </main>

    </div>

</body>

</html>