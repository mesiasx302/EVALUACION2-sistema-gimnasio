<?php
require APP_PATH . '/views/layouts/header.php';
require APP_PATH . '/views/layouts/sidebar.php';
?>

<div class="page-heading">
    <div>
        <p class="eyebrow">GESTIÓN</p>
        <h1>Miembros</h1>
        <p>Administra los clientes del gimnasio.</p>
    </div>

    <a class="btn" href="/miembros/crear">
        + Nuevo miembro
    </a>
</div>

<div class="table-wrap">
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Nombre</th>
                <th>Apellido</th>
                <th>Fecha nacimiento</th>
                <th>Membresía</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>
            <?php $registros ??= []; ?>

            <?php if (!$registros): ?>
                <tr>
                    <td colspan="6" class="empty">
                        Todavía no hay miembros registrados.
                    </td>
                </tr>
            <?php endif; ?>

            <?php foreach ($registros as $r): ?>
                <tr>
                    <td><?= e($r['miembro_id']) ?></td>
                    <td><?= e($r['nombre']) ?></td>
                    <td><?= e($r['apellido']) ?></td>
                    <td><?= e($r['fecha_nacimiento']) ?></td>

                    <td>
                        <span class="tag">
                            <?= e($r['tipo_membresia']) ?>
                        </span>
                    </td>

                    <td class="actions">
                        <a href="/miembros/editar?id=<?= e($r['miembro_id']) ?>">
                            Editar
                        </a>

                        <form
                            method="post"
                            action="/miembros/eliminar"
                            data-confirm="¿Eliminar este miembro?"
                        >
                            <input
                                type="hidden"
                                name="csrf"
                                value="<?= e(csrf_token()) ?>"
                            >

                            <input
                                type="hidden"
                                name="id"
                                value="<?= e($r['miembro_id']) ?>"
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

<?php
require APP_PATH . '/views/layouts/footer.php';
?>