<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registrar Mascota - Veterinaria</title>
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
                <h2>Registrar Nueva Mascota</h2>
                <a href="/VETERINARIA_DAW/public/index.php?url=dashboard" class="btn-back">Volver</a>
            </div>

            <!-- MENSAJES -->
            <?php if (isset($exito)): ?>
                <div class="alert alert-success">
                    ✅ <?= $exito ?>
                </div>
            <?php endif; ?>

            <?php if (isset($error)): ?>
                <div class="alert alert-error">
                    ❌ <?= $error ?>
                </div>
            <?php endif; ?>

            <!-- FORMULARIO -->
            <div class="form-container">
                <form method="POST" class="mascota-form">

                    <div class="form-row">
                        <div class="form-group">
                            <label for="nombre">Nombre de la Mascota *</label>
                            <input
                                type="text"
                                id="nombre"
                                name="nombre"
                                placeholder="Ej: Firulais"
                                required>
                        </div>

                        <div class="form-group">
                            <label for="especie">Especie</label>
                            <select id="especie" name="especie">
                                <option value="">Seleccionar...</option>
                                <option value="Perro">Perro</option>
                                <option value="Gato">Gato</option>
                                <option value="Conejo">Conejo</option>
                                <option value="Hamster">Hamster</option>
                                <option value="Ave">Ave</option>
                                <option value="Otro">Otro</option>
                            </select>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="raza">Raza</label>
                            <input
                                type="text"
                                id="raza"
                                name="raza"
                                placeholder="Ej: Labrador">
                        </div>

                        <div class="form-group">
                            <label for="fecha_nacimiento">Fecha de Nacimiento</label>
                            <input
                                type="date"
                                id="fecha_nacimiento"
                                name="fecha_nacimiento">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="sexo">Sexo *</label>
                            <select id="sexo" name="sexo" required>
                                <option value="">Seleccionar...</option>
                                <option value="Macho">Macho</option>
                                <option value="Hembra">Hembra</option>
                            </select>
                        </div>

                        <div class="form-group">
                            <label for="color">Color</label>
                            <input
                                type="text"
                                id="color"
                                name="color"
                                placeholder="Ej: Café con blanco">
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="peso">Peso (kg)</label>
                            <input
                                type="number"
                                id="peso"
                                name="peso"
                                step="0.01"
                                placeholder="Ej: 12.5">
                        </div>
                    </div>

                    <div class="form-actions">
                        <button type="submit" class="btn-submit">
                            Guardar
                        </button>
                        <a href="/VETERINARIA_DAW/public/index.php?url=dashboard" class="btn-cancel">
                            Cancelar
                        </a>
                    </div>

                </form>
            </div>

        </main>

    </div>

</body>

</html>