<?php require APP_PATH . '/views/layouts/header.php'; require APP_PATH . '/views/layouts/sidebar.php'; ?>
<div class="page-heading"><div><p class="eyebrow">PLANIFICACIÓN</p><h1><?= e($titulo) ?></h1></div><a class="btn btn-light" href="/sesiones">← Volver</a></div>
<form class="form-card" method="post"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>">
<label>Miembro<select name="miembro_id" required><option value="">Selecciona un miembro...</option><?php foreach ($catalogos['miembros'] as $m): ?><option value="<?= e($m['miembro_id']) ?>" <?= ((int)($registro['miembro_id'] ?? $_POST['miembro_id'] ?? 0) === (int)$m['miembro_id']) ? 'selected' : '' ?>><?= e($m['nombre'].' '.$m['apellido']) ?></option><?php endforeach; ?></select></label>
<label>Entrenador<select name="entrenador_id" required><option value="">Selecciona un entrenador...</option><?php foreach ($catalogos['entrenadores'] as $t): ?><option value="<?= e($t['entrenador_id']) ?>" <?= ((int)($registro['entrenador_id'] ?? $_POST['entrenador_id'] ?? 0) === (int)$t['entrenador_id']) ? 'selected' : '' ?>><?= e($t['nombre']) ?></option><?php endforeach; ?></select></label>
<label>Fecha y hora<input type="datetime-local" name="fecha_sesion" required value="<?= e(isset($registro['fecha_sesion']) ? date('Y-m-d\TH:i', strtotime($registro['fecha_sesion'])) : ($_POST['fecha_sesion'] ?? '')) ?>"></label>
<label>Descripción<textarea name="descripcion" maxlength="200" rows="3"><?= e($registro['descripcion'] ?? $_POST['descripcion'] ?? '') ?></textarea></label>
<?php if (!$catalogos['miembros'] || !$catalogos['entrenadores']): ?><p class="help">Primero registra al menos un miembro y un entrenador.</p><?php endif; ?>
<div class="form-actions"><button class="btn" type="submit">Guardar</button><a class="btn btn-light" href="/sesiones">Cancelar</a></div></form>
<?php require APP_PATH . '/views/layouts/footer.php'; ?>
