<aside class="sidebar">
    <div class="brand">GYM<span>CONTROL</span></div>
    <p class="menu-label">MENÚ PRINCIPAL</p>
    <a href="/">Panel principal</a>
    <a href="/miembros">Miembros</a>
    <a href="/entrenadores">Entrenadores</a>
    <a href="/sesiones">Sesiones</a>
    <div class="sidebar-note">Sistema de gestión<br>de gimnasio</div>
</aside>
<main class="main">
    <header class="topbar"><span>Administración del gimnasio</span><span class="status">● Sistema activo</span></header>
    <section class="content">
        <?php if (!empty($flash)): ?>
            <div class="alert <?= e($flash['tipo']) ?>"><?= e($flash['mensaje']) ?></div>
        <?php endif; ?>
