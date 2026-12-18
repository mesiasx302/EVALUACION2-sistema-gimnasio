<?php require APP_PATH . '/views/layouts/header.php';
require APP_PATH . '/views/layouts/sidebar.php'; ?>
<div class="page-heading">
    <div>
        <p class="eyebrow">GESTIÓN</p>
        <h1>Entrenadores</h1>
        <p>Administra el equipo de entrenadores.</p>
    </div><a class="btn" href="/entrenadores/crear">+ Nuevo entrenador</a>
</div>
<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Especialidad</th>
                <th>Teléfono</th>
                <th>Correo</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
<?php $registros ??= []; ?>

<?php if (!$registros): ?>
    <tr>
        <td colspan="6" class="empty">
            Todavía no hay entrenadores registrados.
        </td>
    </tr>
<?php endif; ?>

<?php foreach ($registros as $r): ?>
    <tr>
        <td><?= e($r['entrenador_id']) ?></td>
        <td><?= e($r['nombre']) ?></td>
        <td><?= e($r['especialidad']) ?></td>
        <td><?= e($r['telefono']) ?></td>
        <td><?= e($r['email']) ?></td>

        <td class="actions">
            <a href="/entrenadores/editar?id=<?= e($r['entrenador_id']) ?>">
                Editar
            </a>

            <form
                method="post"
                action="/entrenadores/eliminar"
                data-confirm="¿Eliminar este entrenador?"
            >
                <input
                    type="hidden"
                    name="csrf"
                    value="<?= e(csrf_token()) ?>"
                >

                <input
                    type="hidden"
                    name="id"
                    value="<?= e($r['entrenador_id']) ?>"
                >

                <button class="link danger" type="submit">
                    Eliminar
                </button>
            </form>
        </td>
    </tr>
<?php endforeach; ?>

        </tbody>
    </table>
</div>

<?php require APP_PATH . '/views/layouts/footer.php'; ?>