<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clientes - Veterinaria</title>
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

            <div class="clientes-header">
                <div>
                    <h2>Clientes</h2>
                </div>
                <a href="/VETERINARIA_DAW/public/index.php?url=clientes/crear" class="btn-primary">
                    Nuevo Cliente
                </a>
            </div>

            <!-- BÚSQUEDA POR CEDULA -->
            <div class="search-section">
                <form method="POST" class="search-form">
                    <input type="text" name="cedula" placeholder="Buscar por cédula..." required>
                    <button type="submit" name="buscar_cedula" class="btn-search">Buscar</button>
                </form>

                <?php if (!empty($error)): ?>
                    <div class="alert alert-error">
                        ⚠️ <?= htmlspecialchars($error) ?>
                    </div>
                <?php endif; ?>

                <?php if ($cliente_encontrado): ?>
                    <div class="cliente-encontrado">
                        <h3>Cliente Encontrado:</h3>
                        <p><strong>Nombre:</strong> <?= htmlspecialchars($cliente_encontrado['nombre']) ?></p>
                        <p><strong>Email:</strong> <?= htmlspecialchars($cliente_encontrado['email'] ?? '-') ?></p>
                        <p><strong>Cédula:</strong> <?= htmlspecialchars($cliente_encontrado['cedula']) ?></p>
                        <p><strong>Teléfono:</strong> <?= htmlspecialchars($cliente_encontrado['telefono'] ?? '-') ?></p>
                    </div>
                <?php endif; ?>
            </div>

            <!-- TABLA DE CLIENTES -->
            <div class="table-container">
                <?php if (empty($clientes)): ?>
                    <div class="empty-state">
                        <p>No hay clientes registrados</p>
                    </div>
                <?php else: ?>
                    <table class="data-table">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Email</th>
                                <th>Cédula</th>
                                <th>Teléfono</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($clientes as $cliente): ?>
                                <tr>
                                    <td><?= htmlspecialchars($cliente['id_usuario']) ?></td>
                                    <td><?= htmlspecialchars($cliente['nombre']) ?></td>
                                    <td><?= htmlspecialchars($cliente['email'] ?? '-') ?></td>
                                    <td><?= htmlspecialchars($cliente['cedula']) ?></td>
                                    <td><?= htmlspecialchars($cliente['telefono'] ?? '-') ?></td>
                                    <td>
                                        <a href="/VETERINARIA_DAW/public/index.php?url=clientes/editar&id=<?= $cliente['id_usuario'] ?>" class="btn-edit">Editar</a>
                                        <a href="/VETERINARIA_DAW/public/index.php?url=clientes/eliminar&id=<?= $cliente['id_usuario'] ?>" class="btn-delete" onclick="return confirm('¿Eliminar este cliente?')">Eliminar</a>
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