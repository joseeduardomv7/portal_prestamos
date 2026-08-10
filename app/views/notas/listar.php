<?php

$cliente_id  = (int)($cliente_id ?? 0);
$prestamo_id = (int)($prestamo_id ?? 0);

?>

<div class="titulo-con-volver">

    <h5 class="mb-0">NOTAS</h5>

</div>

<hr>

<div class="d-flex justify-content-end align-items-center mb-3">

</div>

<div class="table-responsive">

    <table class="table table-bordered table-hover align-middle text-center table-sm tabla-compacta">

        <thead class="encabezado-verde">

            <tr>

                <th style="width: 140px;">Fecha</th>

                <th style="width: 330px;">Cliente</th>

                <th>Nota</th>

                <th style="width: 1%; white-space: nowrap;">Acciones</th>

            </tr>

        </thead>

        <tbody>

            <?php if (!empty($notas)): ?>

                <?php foreach ($notas as $n): ?>

                    <tr>

                        <td>
                            <?= date('d/m/Y H:i', strtotime($n['fecha_registro'])) ?>
                        </td>

                        <td>

                            <?= htmlspecialchars(
                                ($n['cve_grupo'] ?? 'SIN GRUPO') . ' ' .
                                    $n['cliente_nombre'] . ' ' .
                                    $n['cliente_paterno'] . ' ' .
                                    $n['cliente_materno'],
                                ENT_QUOTES
                            ) ?>

                        </td>

                        <td class="text-start nota-descripcion">
                            <?= nl2br(htmlspecialchars(trim($n['nota']), ENT_QUOTES)) ?>
                        </td>

                        <td class="col-acciones">

                            <div class="d-flex justify-content-start align-items-center gap-1 flex-wrap">

                                <form
                                    method="POST"
                                    action="index.php?controller=nota&action=eliminar">


                                    <input
                                        type="hidden"
                                        name="csrf_token"
                                        value="<?= htmlspecialchars($this->csrfToken(), ENT_QUOTES) ?>">

                                    <input
                                        type="hidden"
                                        name="id"
                                        value="<?= (int)$n['id'] ?>">

                                    <input
                                        type="hidden"
                                        name="cliente_id"
                                        value="<?= $cliente_id ?>">

                                    <input
                                        type="hidden"
                                        name="prestamo_id"
                                        value="<?= $prestamo_id ?>">

                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm"
                                        onclick="mostrarConfirmacionNota(<?= (int)$n['id'] ?>)">
                                        Eliminar
                                    </button>

                                </form>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="4">
                        No hay notas registradas.
                    </td>

                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>

<?php
render_pagination(
    $pagination ?? [],
    'index.php?controller=nota&action=index'
        . ($cliente_id ? '&cliente_id=' . $cliente_id : '')
        . ($prestamo_id ? '&prestamo_id=' . $prestamo_id : '')
);
?>

<div id="confirmBoxNota" class="confirm-overlay" style="display:none;">

    <div class="confirm-content">

        <p>
            ¿Seguro que deseas eliminar esta nota?
        </p>

        <form
            id="formEliminarNota"
            method="POST"
            action="index.php?controller=nota&action=eliminar">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($this->csrfToken(), ENT_QUOTES) ?>">

            <input
                type="hidden"
                name="id"
                id="notaIdEliminar">

            <input
                type="hidden"
                name="cliente_id"
                value="<?= $cliente_id ?>">

            <input
                type="hidden"
                name="prestamo_id"
                value="<?= $prestamo_id ?>">


            <div class="d-flex justify-content-center gap-2">

                <button
                    type="button"
                    class="btn btn-secondary btn-sm"
                    onclick="cerrarConfirmacionNota()">
                    Cancelar
                </button>

                <button
                    type="submit"
                    class="btn btn-danger btn-sm">
                    Eliminar
                </button>

            </div>

        </form>

    </div>

</div>

<script>
    function mostrarConfirmacionNota(id) {
        document.getElementById('notaIdEliminar').value = id;

        document.getElementById('confirmBoxNota').style.display = 'flex';
    }


    function cerrarConfirmacionNota() {
        document.getElementById('confirmBoxNota').style.display = 'none';
    }
</script>