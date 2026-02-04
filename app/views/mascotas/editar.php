<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Editar Mascota - Veterinaria</title>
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
                <h2>Editar Mascota: <?= htmlspecialchars($mascota['nombre']) ?></h2>
                <a href="/VETERINARIA_DAW/public/index.php?url=mascotas/listar" class="btn-back">← Volver</a>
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
                            <input type="text" name="nombre" required value="<?= htmlspecialchars($mascota['nombre']) ?>">
                        </div>
                        <div class="form-group">
                            <label>Especie *</label>
                            <input type="text" name="especie" required value="<?= htmlspecialchars($mascota['especie'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Raza</label>
                            <input type="text" name="raza" value="<?= htmlspecialchars($mascota['raza'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Sexo</label>
                            <select name="sexo">
                                <option value="">Seleccionar...</option>
                                <option value="Macho" <?= ($mascota['sexo'] ?? '') === 'Macho' ? 'selected' : '' ?>>Macho</option>
                                <option value="Hembra" <?= ($mascota['sexo'] ?? '') === 'Hembra' ? 'selected' : '' ?>>Hembra</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Fecha de Nacimiento</label>
                            <input type="date" name="fecha_nacimiento" value="<?= htmlspecialchars($mascota['fecha_nacimiento'] ?? '') ?>">
                        </div>
                        <div class="form-group">
                            <label>Color</label>
                            <input type="text" name="color" value="<?= htmlspecialchars($mascota['color'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label>Peso (kg)</label>
                            <input type="number" name="peso" step="0.1" value="<?= htmlspecialchars($mascota['peso'] ?? '') ?>">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">Actualizar Mascota</button>
                        <a href="/VETERINARIA_DAW/public/index.php?url=mascotas/listar" class="btn-cancel">Cancelar</a>
                    </div>

                </form>
            </div>

        </main>

    </div>

</body>

</html>