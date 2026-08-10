<?php if (!empty($alerta)): ?>

    <?= $alerta ?>

<?php endif; ?>

<h5 class="mb-2">PENALIZACIÓN POR MORA</h5>
<hr>

<div class="d-flex justify-content-between align-items-center mb-2">
    <h6 class="mb-0"></h6>

    <a
        href="index.php?controller=configuracion&action=crearPenalizacion"
        class="link-azul">
        Nueva Regla
    </a>

</div>

<div class="table-responsive mt-4">

    <table class="table table-bordered table-hover align-middle text-center table-sm tabla-compacta">

        <thead class="encabezado-verde">
            <tr>
                <th>Nombre</th>
                <th style="width: 100px;">Días Atraso</th>
                <th style="width: 100px;">Interés %</th>
                <th style="width: 100px;">Monto Fijo</th>
                <th style="width: 300px;">Descripción</th>
                <th style="width: 150px;">Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($reglas)): ?>

                <?php foreach ($reglas as $row): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars($row['nombre']) ?>
                        </td>

                        <td>
                            <?= $row['dias_atraso_minimo'] ?> -
                            <?= (
                                $row['dias_atraso_maximo'] === null
                                ? 'Sin límite'
                                : $row['dias_atraso_maximo']
                            ) ?>
                        </td>

                        <td>
                            <?= $row['porcentaje_interes'] ?>%
                        </td>

                        <td>
                            $ <?= number_format($row['monto_fijo'], 2) ?>
                        </td>

                        <td>
                            <?= htmlspecialchars($row['descripcion'] ?? '') ?>
                        </td>

                        <td>
                            <div class="d-flex justify-content-center gap-1">

                                <a
                                    href="index.php?controller=configuracion&action=editarPenalizacion&id=<?= (int)$row['id'] ?>"
                                    class="btn btn-warning btn-sm"
                                    style="width: 90px;">
                                    Editar
                                </a>

                                <a href="index.php?controller=configuracion&action=togglePenalizacion&id=<?= (int)$row['id'] ?>" class="btn <?= !empty($row['activo']) ? 'btn-secondary' : 'btn-success' ?> btn-sm" style="width: 90px;"> <?= !empty($row['activo']) ? 'Desactivar' : 'Activar' ?> </a>

                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="6">
                        No hay reglas de mora registradas.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>

<?php render_pagination(
    $pagination ?? [],
    'index.php?controller=configuracion&action=penalizacion'
); ?>