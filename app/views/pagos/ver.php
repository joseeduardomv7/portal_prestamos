<?php if (!isset($prestamo) || !$prestamo): ?>
    <div class="alert alert-danger">
        Préstamo no encontrado.
    </div>
    <?php return; ?>
<?php endif; ?>

<div class="titulo-con-volver">
    <h5 class="mb-0">PAGOS DEL PRÉSTAMO</h5>

    <a href="index.php?controller=prestamo&action=prestamosCliente&id_cliente=<?= $prestamo['id_cliente'] ?>&grupo_id=<?= $prestamo['grupo_id'] ?>"
        class="btn btn-secondary btn-sm btn-volver-ancho">
        Volver
    </a>
</div>

<hr>

<div class="table-responsive mb-3">

    <table class="table table-bordered table-hover align-middle text-center table-sm tabla-compacta">

        <thead class="encabezado-verde">
            <tr>
                <th>Clave</th>
                <th>Cliente</th>
                <th>Monto</th>
                <th>Total</th>
                <th>Saldo</th>
                <th>Interés</th>
                <th>Modalidad</th>
                <th>Fecha Inicio</th>
                <th>Estado</th>

                <?php if ((float)$prestamo['saldo'] > 0): ?>
                    <th>Acción</th>
                <?php endif; ?>
            </tr>
        </thead>

        <tbody>
            <tr>
                <td>
                    <?= htmlspecialchars(
                        $prestamo['cve_grupo'],
                        ENT_QUOTES
                    ) ?>
                </td>

                <td>
                    <?= htmlspecialchars(
                        $prestamo['nombre'] . ' ' .
                            $prestamo['paterno'] . ' ' .
                            $prestamo['materno'],
                        ENT_QUOTES
                    ) ?>
                </td>

                <td>
                    $<?= number_format(
                            $prestamo['monto_prestado'],
                            2
                        ) ?>
                </td>

                <td>
                    $<?= number_format(
                            $prestamo['monto_total'],
                            2
                        ) ?>
                </td>

                <td>
                    $<?= number_format(
                            $prestamo['saldo'],
                            2
                        ) ?>
                </td>

                <td>
                    <?= number_format(
                        $prestamo['interes_porcentaje'],
                        2
                    ) ?> %
                </td>

                <td>
                    <?= htmlspecialchars(
                        ucfirst($prestamo['modalidad']),
                        ENT_QUOTES
                    ) ?>
                </td>

                <td>
                    <?= date(
                        "d/m/Y",
                        strtotime($prestamo['fecha_inicio'])
                    ) ?>
                </td>

                <td class="estado-celda estado-<?= htmlspecialchars($prestamo['estado'], ENT_QUOTES) ?>">

                    <?= $prestamo['estado'] === 'pagado'
                        ? 'Liquidado'
                        : htmlspecialchars(ucfirst($prestamo['estado']), ENT_QUOTES)
                    ?>

                </td>

                <?php if ((float)$prestamo['saldo'] > 0): ?>
                    <td>
                        <a href="index.php?controller=pago&action=pagar&id=<?= $prestamo['id'] ?>"
                            class="btn btn-danger btn-sm w-100">
                            Pagar
                        </a>
                    </td>
                <?php endif; ?>

            </tr>
        </tbody>

    </table>

</div>

<div class="table-responsive">

    <table class="table table-bordered table-hover align-middle text-center table-sm tabla-compacta">

        <thead class="encabezado-verde">
            <tr>
                <th>Fecha</th>
                <th>Programado</th>
                <th>Pagado</th>
                <th>Mora</th>
                <th>Estado</th>
                <th style="width: 100px;">Recibo</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($pagos)): ?>

                <?php foreach ($pagos as $pg): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars(
                                date(
                                    "d/m/Y",
                                    strtotime($pg['fecha'])
                                ),
                                ENT_QUOTES
                            ) ?>
                        </td>

                        <td>$<?= number_format((float)$pg['monto'], 2) ?></td>
                        <td>$<?= number_format((float)($pg['monto_pagado'] ?? 0), 2) ?></td>
                        <td>$<?= number_format((float)($pg['monto_mora'] ?? 0), 2) ?></td>

                        <td class="estado-celda estado-<?= htmlspecialchars($pg['estado'], ENT_QUOTES) ?>">
                            <?= htmlspecialchars(
                                ucfirst($pg['estado']),
                                ENT_QUOTES
                            ) ?>
                        </td>

                        <td>

                            <?php if ($pg['estado'] === 'pagado'): ?>

                                <a href="index.php?controller=pago&action=generarRecibo&id=<?= (int)$pg['id'] ?>"
                                    target="_blank"
                                    class="btn btn-primary btn-sm">

                                    Generar recibo

                                </a>

                            <?php else: ?>

                                <span class="text-muted">
                                    No disponible
                                </span>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="6">
                        No hay pagos registrados
                    </td>

                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>
<?php render_pagination($pagination ?? [], 'index.php?controller=pago&action=listar&id=' . (int)$prestamo['id']); ?>