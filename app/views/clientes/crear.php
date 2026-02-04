<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Cliente - Veterinaria</title>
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

            <div class="form-header">
                <h2>Registrar Nuevo Cliente</h2>
                <a href="/VETERINARIA_DAW/public/index.php?url=clientes/listar" class="btn-back">Volver</a>
            </div>

            <div class="form-container">

                <?php if (!empty($error)): ?>
                    <div class="alert alert-error">⚠️ <?= htmlspecialchars($error) ?></div>
                <?php endif; ?>

                <?php if (!empty($exito)): ?>
                    <div class="alert alert-success">✓ <?= htmlspecialchars($exito) ?></div>
                <?php endif; ?>

                <form method="POST" class="cliente-form">

                    <div class="form-row">
                        <div class="form-group">
                            <label>Nombre *</label>
                            <input type="text" name="nombre" required value="<?= htmlspecialchars($nombre) ?>">
                        </div>
                        <div class="form-group">
                            <label>Cédula *</label>
                            <input type="text" name="cedula" required value="<?= htmlspecialchars($cedula) ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Email</label>
                            <input type="text" name="email" placeholder="ejemplo@correo.com" value="<?= htmlspecialchars($email) ?>">
                        </div>
                        <div class="form-group">
                            <label>Teléfono</label>
                            <input type="tel" name="telefono" value="<?= htmlspecialchars($telefono) ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Contraseña *</label>
                            <input type="password" name="password" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Dirección</label>
                            <textarea name="direccion" rows="3"><?= htmlspecialchars($direccion) ?></textarea>
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">Registrar Cliente</button>
                        <a href="/VETERINARIA_DAW/public/index.php?url=clientes/listar" class="btn-cancel">Cancelar</a>
                    </div>

                </form>
            </div>

        </main>

    </div>

</body>

</html>