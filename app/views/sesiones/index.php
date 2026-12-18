<?php require APP_PATH . '/views/layouts/header.php'; require APP_PATH . '/views/layouts/sidebar.php'; ?>
<div class="page-heading"><div><p class="eyebrow">PLANIFICACIÓN</p><h1>Sesiones</h1><p>Consulta y administra las sesiones de entrenamiento.</p></div><a class="btn" href="/sesiones/crear">+ Nueva sesión</a></div>
<div class="table-wrap"><table><thead><tr><th>ID</th><th>Miembro</th><th>Entrenador</th><th>Fecha y hora</th><th>Descripción</th><th>Acciones</th></tr></thead><tbody>
<?php if (!$registros): ?><tr><td colspan="6" class="empty">Todavía no hay sesiones registradas.</td></tr><?php endif; ?>
<?php foreach ($registros as $r): ?><tr><td><?= e($r['sesion_id']) ?></td><td><?= e($r['miembro']) ?></td><td><?= e($r['entrenador']) ?></td><td><?= e($r['fecha_sesion']) ?></td><td><?= e($r['descripcion']) ?></td><td class="actions"><a href="/sesiones/editar?id=<?= e($r['sesion_id']) ?>">Editar</a><form method="post" action="/sesiones/eliminar" data-confirm="¿Eliminar esta sesión?"><input type="hidden" name="csrf" value="<?= e(csrf_token()) ?>"><input type="hidden" name="id" value="<?= e($r['sesion_id']) ?>"><button class="link danger" type="submit">Eliminar</button></form></td></tr><?php endforeach; ?>
</tbody></table></div>
<?php require APP_PATH . '/views/layouts/footer.php'; ?>
