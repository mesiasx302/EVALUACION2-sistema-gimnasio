<?php require APP_PATH . '/views/layouts/header.php';
require APP_PATH . '/views/layouts/sidebar.php'; ?>
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTIÓN DE ENTRENADORES</p>
        <h1><?= e($titulo) ?></h1>
    </div><a class="btn btn-light" href="/entrenadores">← Volver</a>
</div>
<form class="form-card" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Nombre completo<input name="nombre" maxlength="100" required value="<?= e($registro['nombre'] ?? $_POST['nombre'] ?? '') ?>"></label>
    <label>Especialidad<input name="especialidad" maxlength="100" value="<?= e($registro['especialidad'] ?? $_POST['especialidad'] ?? '') ?>" placeholder="Ej. Musculación, cardio, yoga"></label>
    <label>Teléfono<input name="telefono" maxlength="20" value="<?= e($registro['telefono'] ?? $_POST['telefono'] ?? '') ?>"></label>
    <label>Correo electrónico<input type="email" name="email" maxlength="100" value="<?= e($registro['email'] ?? $_POST['email'] ?? '') ?>"></label>
    <div class="form-actions"><button class="btn" type="submit">Guardar</button><a class="btn btn-light" href="/entrenadores">Cancelar</a></div>
</form>
<?php require APP_PATH . '/views/layouts/footer.php'; ?>