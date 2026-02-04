<!-- BARRA LATERAL -->
<aside class="sidebar">
    <nav class="sidebar-nav">
        <a href="/VETERINARIA_DAW/public/index.php?url=dashboard" class="sidebar-link <?= $pagina_activa === 'dashboard' ? 'active' : '' ?>">
            <span class="icon">🏠</span>
            <span>Inicio</span>
        </a>
        <a href="/VETERINARIA_DAW/public/index.php?url=clientes/listar" class="sidebar-link <?= $pagina_activa === 'clientes' ? 'active' : '' ?>">
            <span class="icon">👥</span>
            <span>Clientes</span>
        </a>
        <a href="/VETERINARIA_DAW/public/index.php?url=mascotas/listar" class="sidebar-link <?= $pagina_activa === 'mascotas' ? 'active' : '' ?>">
            <span class="icon">🐾</span>
            <span>Mascotas</span>
        </a>
        <a href="#" class="sidebar-link disabled">
            <span class="icon">📋</span>
            <span>Mensajes</span>
        </a>
    </nav>
</aside>