<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Iniciar sesión</title>

    <link rel="stylesheet" href="/VETERINARIA_DAW/public/css/normalize.css">
    <link rel="stylesheet" href="/VETERINARIA_DAW/public/css/styles.css">
</head>

<body class="auth-body">

    <div class="auth-container">
        <!-- Logo y nombre juntos -->
        <div class="auth-header">
            <img src="/VETERINARIA_DAW/public/img/veterinario_.png" alt="Veterinaria" class="auth-logo">
            <div class="auth-title">
                <h1>MedicalPet</h1>
            </div>
        </div>

        <h2>Iniciar sesión</h2>
        
        <form method="POST">
            <div class="auth-group">
                <label>Email</label>
                <input
                    type="email"
                    name="email"
                    placeholder="correo@ejemplo.com"
                    required>
            </div>

            <div class="auth-group">
                <label>Contraseña</label>
                <input
                    type="password"
                    name="password"
                    placeholder="********"
                    required>
            </div>

            <button class="auth-btn" type="submit">Ingresar</button>
        </form>
    </div>

</body>

</html>