<?php require APP_PATH . '/views/layouts/header.php';
require APP_PATH . '/views/layouts/sidebar.php'; ?>
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTIÓN DE MIEMBROS</p>
        <h1><?= e($titulo) ?></h1>
    </div><a class="btn btn-light" href="/miembros">← Volver</a>
</div>
<form class="form-card" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
    <label>Nombre<input name="nombre" maxlength="50" required value="<?= e($registro['nombre'] ?? $_POST['nombre'] ?? '') ?>"></label>
    <label>Apellido<input name="apellido" maxlength="50" required value="<?= e($registro['apellido'] ?? $_POST['apellido'] ?? '') ?>"></label>
    <label>Fecha de nacimiento<input type="date" name="fecha_nacimiento" required value="<?= e($registro['fecha_nacimiento'] ?? $_POST['fecha_nacimiento'] ?? '') ?>"></label>
    <label>Tipo de membresía<select name="tipo_membresia" required>
            <option value="">Selecciona...</option><?php foreach (['Mensual', 'Trimestral', 'Semestral', 'Anual'] as $tipo): ?><option value="<?= e($tipo) ?>" <?= (($registro['tipo_membresia'] ?? $_POST['tipo_membresia'] ?? '') === $tipo) ? 'selected' : '' ?>><?= e($tipo) ?></option><?php endforeach; ?>
        </select></label>
    <div class="form-actions"><button class="btn" type="submit">Guardar</button><a class="btn btn-light" href="/miembros">Cancelar</a></div>
</form>
<?php require APP_PATH . '/views/layouts/footer.php'; ?>