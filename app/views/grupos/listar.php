<?php

$q = $q ?? '';

$error = $_GET['error'] ?? null;
$ok = $_GET['ok'] ?? null;

?>

<h5 class="mb-2">GRUPOS</h5>
<hr>

<div class="d-flex justify-content-between align-items-center mb-3">

    <form class="d-flex" method="GET" autocomplete="off">

        <input type="hidden" name="controller" value="grupo">
        <input type="hidden" name="action" value="index">

        <input
            class="form-control me-2"
            type="text"
            name="q"
            placeholder="Buscar"
            value="<?= htmlspecialchars($q, ENT_QUOTES) ?>">

    </form>

    <a href="index.php?controller=grupo&action=crear" class="link-azul">
        Nuevo Grupo
    </a>

</div>

<?php if ($ok === 'creado'): ?>
    <div class="alert alert-success">Grupo creado correctamente.</div>
<?php endif; ?>

<?php if ($ok === 'actualizado'): ?>
    <div class="alert alert-success">Grupo actualizado correctamente.</div>
<?php endif; ?>

<?php if ($ok === 'eliminado'): ?>
    <div class="alert alert-success">Grupo eliminado correctamente.</div>
<?php endif; ?>

<?php if ($error === 'tiene_clientes'): ?>
    <div class="alert alert-danger">
        Este grupo tiene clientes registrados y no puede eliminarse.
    </div>
<?php endif; ?>

<?php if ($error === 'no_encontrado'): ?>
    <div class="alert alert-danger">
        El grupo no fue encontrado.
    </div>
<?php endif; ?>

<?php if ($error === 'id_invalido'): ?>
    <div class="alert alert-danger">
        El identificador del grupo no es válido.
    </div>
<?php endif; ?>

<?php if ($error === 'error_eliminar' || $error === 'no_eliminado'): ?>
    <div class="alert alert-danger">
        No se pudo eliminar el grupo.
    </div>
<?php endif; ?>

<div class="table-responsive">

    <table class="table table-bordered table-hover align-middle text-center table-sm tabla-compacta">
        <thead class="encabezado-verde">
            <tr>
                <th>Clave</th>
                <th>Paterno</th>
                <th>Materno</th>
                <th>Teléfono</th>
                <th>Clientes</th>
                <th class="col-acciones">Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($grupos)): ?>

                <?php foreach ($grupos as $g): ?>

                    <?php $tieneClientes = ((int)$g['total_clientes'] > 0); ?>

                    <tr>

                        <td><?= htmlspecialchars($g['cve_grupo'], ENT_QUOTES) ?></td>

                        <td><?= htmlspecialchars($g['paterno'], ENT_QUOTES) ?></td>

                        <td><?= htmlspecialchars($g['materno'], ENT_QUOTES) ?></td>

                        <td><?= htmlspecialchars($g['telefono'], ENT_QUOTES) ?></td>

                        <td><?= (int)$g['total_clientes'] ?></td>

                        <td class="col-acciones">
                            <div class="d-flex justify-content-start align-items-center gap-1 flex-wrap">

                                <a
                                    href="index.php?controller=cliente&action=crear&cve_grupo=<?= urlencode($g['cve_grupo']) ?>"
                                    class="btn btn-primary btn-sm">
                                    Agregar
                                </a>

                                <a
                                    href="index.php?controller=grupo&action=editar&id=<?= (int)$g['id'] ?>"
                                    class="btn btn-warning btn-sm">
                                    Editar
                                </a>

                                <?php if (!$tieneClientes): ?>

                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm"
                                        onclick="mostrarConfirmacionGrupo(<?= (int)$g['id'] ?>)">
                                        Eliminar
                                    </button>

                                <?php endif; ?>

                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="6">
                        <?= $q !== ''
                            ? 'No se encontraron grupos con esa búsqueda.'
                            : 'No hay grupos registrados.' ?>
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>
    </table>

</div>

<?php render_pagination($pagination ?? [], 'index.php?controller=grupo&action=index' . ($q !== '' ? '&q=' . urlencode($q) : '')); ?>

<div id="confirmBoxGrupo" class="confirm-overlay" style="display:none;">
    <div class="confirm-content">

        <p>¿Seguro que deseas eliminar este grupo?</p>

        <form id="formEliminarGrupo"
            action="index.php?controller=grupo&action=eliminar"
            method="POST">

            <input type="hidden" name="id" id="grupoIdEliminar">

            <div class="d-flex justify-content-center gap-2">

                <button type="button"
                    class="btn btn-secondary btn-sm"
                    onclick="cerrarConfirmacionGrupo()">
                    Cancelar
                </button>

                <button type="submit"
                    class="btn btn-danger btn-sm">
                    Eliminar
                </button>

            </div>

        </form>

    </div>
</div>