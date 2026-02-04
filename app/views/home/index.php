<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>MedicalPet - Veterinaria</title>

    <!-- CSS -->
    <link rel="stylesheet" href="/VETERINARIA_DAW/public/css/normalize.css">
    <link rel="stylesheet" href="/VETERINARIA_DAW/public/css/styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>

<body>
    <?php require_once '../app/views/layouts/header.php'; ?>

    <!-- SECCIÓN HERO / BANNER -->
    <section class="hero" id="inicio">
        <img src="/VETERINARIA_DAW/public/img/veterinaria-para-mascotas.avif" alt="Veterinaria" class="hero-image">
        <div class="hero-content">
            <h1>Bienvenido a la Veterinaria</h1>
            <p>Cuidamos de tus mascotas con amor y profesionalismo</p>
            <a href="#contacto" class="btn-generico">Contáctanos</a>
        </div>
    </section>

    <main>
        <!-- SECCIÓN SERVICIOS -->
        <section class="servicios-section" id="servicios">
            <h2 class="servicios-titulo">S e r v i c i o s</h2>

            <div class="servicios">
                <div class="servicio-item">
                    <img src="/VETERINARIA_DAW/public/img/veterinario_C.png" alt="Consultas">
                    <p>Consultas Generales</p>
                </div>

                <div class="servicio-item">
                    <img src="/VETERINARIA_DAW/public/img/vacunacion-de-animales.png" alt="Vacunaciones">
                    <p>Vacunaciones</p>
                </div>

                <div class="servicio-item">
                    <img src="/VETERINARIA_DAW/public/img/laboratorio.png" alt="Laboratorio">
                    <p>Laboratorio</p>
                </div>

                <div class="servicio-item">
                    <img src="/VETERINARIA_DAW/public/img/perro.png" alt="Grooming">
                    <p>Servicio de aseo y estética animal</p>
                </div>

                <div class="servicio-item">
                    <img src="/VETERINARIA_DAW/public/img/odontologia.png" alt="Dental">
                    <p>Dental</p>
                </div>

                <div class="servicio-item">
                    <img src="/VETERINARIA_DAW/public/img/cono.png" alt="Cirugía">
                    <p>Cirugía</p>
                </div>
            </div>
        </section>

        <!-- SECCIÓN NOSOTROS -->
        <section class="nosotros-section" id="nosotros">
            <div class="nosotros-contenido">

                <div class="nosotros-imagen">
                    <img src="/VETERINARIA_DAW/public/img/Nosotros_animal.jpg" alt="Nuestra clínica veterinaria">
                </div>

                <div class="nosotros-texto">
                    <h2>N o s o t r o s</h2>

                    <p>
                        En Instavet, somos más que una clínica veterinaria. Somos un equipo
                        comprometido con el bienestar y la salud de tus mascotas, brindando
                        atención médica con altos estándares de calidad y profesionalismo.
                    </p>

                    <p>
                        Contamos con más de 15 años de experiencia, tecnología moderna y
                        tratamientos personalizados, porque creemos que cada mascota
                        merece una vida plena y saludable.
                    </p>

                    <div class="nosotros-datos">
                        <div>
                            <h3>100+</h3>
                            <span>Mascotas Atendidas</span>
                        </div>

                        <div>
                            <h3>24/7</h3>
                            <span>Emergencias</span>
                        </div>
                    </div>
                </div>

            </div>
        </section>

        <!-- SECCIÓN CONTACTO / FORMULARIO -->
        <section class="contacto-section" id="contacto">
            <h2>C o n t á c t o</h2>

            <div class="contacto-contenedor">

                <!-- TEXTO IZQUIERDA -->
                <div class="contacto-texto">
                    <p>
                        Contáctanos para agendar citas, realizar consultas o recibir
                        información sobre nuestros servicios veterinarios.
                    </p>
                    <p>
                        Nuestro equipo está listo para brindarte una atención profesional
                        y personalizada para el cuidado de tu mascota.
                    </p>
                </div>

                <!-- FORMULARIO DERECHA -->
                <form class="contacto-formulario">

                    <h3>Contáctanos</h3>

                    <!-- FILA 1 -->
                    <div class="campo doble">
                        <div>
                            <label>Nombre completo</label>
                            <input type="text" placeholder="Tu nombre completo">
                        </div>

                        <div>
                            <label>Teléfono</label>
                            <input type="tel" placeholder="Tu número de teléfono">
                        </div>
                    </div>

                    <!-- FILA 2 -->
                    <div class="campo">
                        <label>Email</label>
                        <input type="email" placeholder="Tu correo">
                    </div>

                    <!-- FILA 3 -->
                    <div class="campo">
                        <label>Mensaje</label>
                        <textarea rows="4" placeholder="Escribe tu mensaje..."></textarea>
                    </div>

                    <button type="submit">Enviar</button>
                </form>


            </div>
        </section>


    </main>

    <?php require_once '../app/views/layouts/footer.php'; ?>

    <!-- Scripts -->
    <script src="/VETERINARIA_DAW/public/js/contact.js"></script>
</body>

</html>