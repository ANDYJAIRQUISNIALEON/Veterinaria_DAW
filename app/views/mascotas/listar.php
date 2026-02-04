<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mascotas - Veterinaria</title>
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

            <?php 
            // Inicializar variables
            $mascota_encontrada = null;
            $error = '';
            $mascotas = $mascotas ?? [];
            ?>

            <div class="clientes-header">
                <div>
                    <h2>Mascotas</h2>
                </div>
                <a href="/VETERINARIA_DAW/public/index.php?url=mascotas/crear" class="btn-primary">
                    Registrar Mascota
                </a>
            </div>

            <!-- BÚSQUEDA POR NOMBRE -->
            <div class="search-section">
                <form method="POST" class="search-form">
                    <input type="text" name="nombre" placeholder="Buscar por nombre..." required>
                    <button type="submit" name="buscar_nombre" class="btn-search">Buscar</button>
                </form>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-error">
                        ⚠️ <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <?php if (!empty($mascota_encontrada)): ?>
                    <div class="cliente-encontrado">
                        <h3>Mascota Encontrada:</h3>
                        <p><strong>Nombre:</strong> <?= htmlspecialchars($mascota_encontrada['nombre']) ?></p>
                        <p><strong>Especie:</strong> <?= htmlspecialchars($mascota_encontrada['especie'] ?? '-') ?></p>
                        <p><strong>Raza:</strong> <?= htmlspecialchars($mascota_encontrada['raza'] ?? '-') ?></p>
                        <p><strong>Propietario:</strong> <?= htmlspecialchars($mascota_encontrada['propietario'] ?? '-') ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- TABLA DE MASCOTAS -->
            <div class="table-container">
                <?php if (empty($mascotas)): ?>
                    <div class="empty-state">
                        <p>No hay mascotas registradas</p>
                    </div>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Especie</th>
                                <th>Raza</th>
                                <th>Propietario</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($mascotas as $mascota): ?>
                                <tr>
                                    <td><?= htmlspecialchars($mascota['id']) ?></td>
                                    <td><?= htmlspecialchars($mascota['nombre']) ?></td>
                                    <td><?= htmlspecialchars($mascota['especie'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($mascota['raza'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($mascota['propietario'] ?? '-') ?></td>
                                    <td>
                                        <a href="/VETERINARIA_DAW/public/index.php?url=mascotas/editar&id=<?= $mascota['id'] ?>" class="btn-edit">Editar</a>
                                        <a href="/VETERINARIA_DAW/public/index.php?url=mascotas/eliminar&id=<?= $mascota['id'] ?>" class="btn-delete" onclick="return confirm('¿Eliminar esta mascota?')">Eliminar</a>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                <?php endif; ?>
            </div>

        </main>

    </div>

</body>

</html>