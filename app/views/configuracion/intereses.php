<?php if (!empty($alerta)): ?>
    <?= $alerta ?>
<?php endif; ?>

<h5 class="mb-2">INTERESES</h5>
<hr>

<div class="d-flex justify-content-end align-items-center mb-3">
    <a href="index.php?controller=configuracion&action=crearInteres" class="link-azul">
        Nueva Regla
    </a>
</div>

<div class="table-responsive mt-4">
    <table class="table table-bordered table-hover align-middle text-center table-sm tabla-compacta" style="width:100%;">

        <thead class="encabezado-verde">
            <tr>
                <th style="width: 100px;">Monto</th>
                <th style="width: 100px;">Meses</th>
                <th style="width: 100px;">Interés %</th>
                <th style="width: 300px;">Descripción</th>
                <th style="width: 150px;">Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($reglas)): ?>

                <?php foreach ($reglas as $row): ?>

                    <tr>

                        <td>
                            <?= number_format($row['monto_minimo'], 0) ?> -
                            <?= ($row['monto_maximo'] === null
                                ? 'Sin límite'
                                : number_format($row['monto_maximo'], 0)) ?>
                        </td>

                        <td>
                            <?= $row['meses_minimo'] ?> -
                            <?= ($row['meses_maximo'] === null
                                ? 'Sin límite'
                                : $row['meses_maximo']) ?>
                        </td>

                        <td>
                            <?= $row['porcentaje'] ?>%
                        </td>

                        <td>
                            <?= htmlspecialchars($row['descripcion'] ?? '') ?>
                        </td>

                        <td>
                            <div class="d-flex justify-content-center gap-1">

                                <a
                                    href="index.php?controller=configuracion&action=editarInteres&id=<?= (int)$row['id'] ?>"
                                    class="btn btn-warning btn-sm"
                                    style="width: 90px;">
                                    Editar
                                </a>

                                <a
                                    href="index.php?controller=configuracion&action=toggleInteres&id=<?= (int)$row['id'] ?>"
                                    class="btn <?= $row['activo'] ? 'btn-secondary' : 'btn-success' ?> btn-sm"
                                    style="width: 90px;">
                                    <?= $row['activo'] ? 'Desactivar' : 'Activar' ?>
                                </a>

                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="5">
                        No hay reglas de interés registradas.
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>
</div>

<?php render_pagination(
    $pagination ?? [],
    'index.php?controller=configuracion&action=intereses'
); ?>