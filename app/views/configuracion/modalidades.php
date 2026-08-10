<?php if (!empty($alerta)): ?>
    <?= $alerta ?>
<?php endif; ?>

<h5 class="mb-2">MODALIDADES DE PAGO</h5>
<hr>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h6 class="mb-0"></h6>

    <a
        href="index.php?controller=configuracion&action=crearModalidad"
        class="link-azul">
        Nueva Modalidad
    </a>
</div>

<div class="table-responsive mt-4">

    <table class="table table-bordered table-hover align-middle text-center table-sm tabla-compacta">

        <thead class="encabezado-verde">
            <tr>
                <th>Nombre</th>
                <th>Días Intervalo</th>
                <th>Descripción</th>
                <th style="width: 150px;">Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($modalidades)): ?>

                <?php foreach ($modalidades as $row): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($row['nombre'], ENT_QUOTES) ?>
                        </td>

                        <td>
                            <?= (int)$row['dias_intervalo'] ?> días
                        </td>

                        <td>
                            <?= htmlspecialchars(
                                $row['descripcion'] ?? '',
                                ENT_QUOTES
                            ) ?>
                        </td>

                        <td>

                            <div class="d-flex justify-content-center gap-1">

                                <a
                                    href="index.php?controller=configuracion&action=editarModalidad&id=<?= (int)$row['id'] ?>"
                                    class="btn btn-warning btn-sm"
                                    style="width: 80px;">
                                    Editar
                                </a>

                                <a
                                    href="index.php?controller=configuracion&action=toggleModalidad&id=<?= (int)$row['id'] ?>"
                                    class="btn <?= $row['activo'] ? 'btn-secondary' : 'btn-success' ?> btn-sm"
                                    style="width: 100px;">
                                    <?= $row['activo'] ? 'Desactivar' : 'Activar' ?>
                                </a>

                            </div>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="4">
                        No hay modalidades registradas.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>

<?php
render_pagination(
    $pagination ?? [],
    'index.php?controller=configuracion&action=modalidades'
);
?>