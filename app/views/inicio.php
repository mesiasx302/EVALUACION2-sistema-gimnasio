<?php require APP_PATH . '/views/layouts/header.php'; require APP_PATH . '/views/layouts/sidebar.php'; ?>
<div class="welcome">
    <p class="eyebrow">PANEL DE CONTROL</p>
    <h1>Bienvenido a GymControl</h1>
    <p>Administra los miembros, entrenadores y sesiones de entrenamiento desde un solo lugar.</p>
</div>
<div class="cards">
    <a class="card" href="/miembros"><span class="card-icon">01</span><h2>Miembros</h2><p>Registra y administra las membresías.</p><b>Ir al módulo →</b></a>
    <a class="card" href="/entrenadores"><span class="card-icon">02</span><h2>Entrenadores</h2><p>Gestiona especialidades y contactos.</p><b>Ir al módulo →</b></a>
    <a class="card" href="/sesiones"><span class="card-icon">03</span><h2>Sesiones</h2><p>Programa entrenamientos y asignaciones.</p><b>Ir al módulo →</b></a>
</div>
<?php require APP_PATH . '/views/layouts/footer.php'; ?>
