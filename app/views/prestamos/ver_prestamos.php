<div class="titulo-con-volver">
    <h5 class="mb-0">PRÉSTAMOS DEL CLIENTE</h5>

    <a
        href="index.php?controller=prestamo&action=ver_clientes&id=<?= $grupo_id ?>"
        class="btn btn-secondary btn-sm btn-volver-ancho">
        Volver
    </a>
</div>

<hr>

<div class="d-flex justify-content-between align-items-center mb-3">

    <form class="d-flex" action="index.php" method="GET">

        <input type="hidden" name="controller" value="prestamo">
        <input type="hidden" name="action" value="prestamosCliente">
        <input type="hidden" name="id_cliente" value="<?= $cliente_id ?>">
        <input type="hidden" name="grupo_id" value="<?= $grupo_id ?>">

        <input
            class="form-control me-2"
            type="text"
            name="fecha"
            placeholder="Buscar"
            value="<?= isset($_GET['fecha']) ? htmlspecialchars($_GET['fecha'], ENT_QUOTES) : '' ?>">

    </form>

    <a
        href="index.php?controller=prestamo&action=crear&id_cliente=<?= (int)$cliente_id ?>&grupo_id=<?= (int)$grupo_id ?>&from=cliente"
        class="link-azul">
        Nuevo Préstamo
    </a>

</div>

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
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($prestamos)): ?>

                <?php foreach ($prestamos as $p): ?>
                    <tr>

                        <td><?= htmlspecialchars($p['cve_grupo'], ENT_QUOTES) ?></td>

                        <td>
                            <?= htmlspecialchars(
                                $p['nombre'] . ' ' . $p['paterno'] . ' ' . $p['materno'],
                                ENT_QUOTES
                            ) ?>
                        </td>

                        <td>$<?= number_format($p['monto_prestado'], 2) ?></td>
                        <td>$<?= number_format($p['monto_total'], 2) ?></td>
                        <td>$<?= number_format($p['saldo'], 2) ?></td>

                        <td><?= number_format($p['interes_porcentaje'], 2) ?> %</td>

                        <td><?= htmlspecialchars(ucfirst($p['modalidad']), ENT_QUOTES) ?></td>

                        <td><?= date("d/m/Y", strtotime($p['fecha_inicio'])) ?></td>

                        <td class="estado-celda estado-<?= htmlspecialchars($p['estado'], ENT_QUOTES) ?>">

                            <?= $p['estado'] === 'pagado'
                                ? 'Liquidado'
                                : htmlspecialchars(ucfirst($p['estado']), ENT_QUOTES)
                            ?>

                        </td>

                        <td>
                            <div class="d-flex justify-content-center gap-2">

                                <a href="index.php?controller=pago&action=listar&id=<?= (int)$p['id'] ?>"
                                    class="btn btn-warning btn-sm"
                                    style="width: 60px;">
                                    Ver
                                </a>

                                <a href="index.php?controller=nota&action=crear&cliente_id=<?= (int)$cliente_id ?>&prestamo_id=<?= (int)$p['id'] ?>"
                                    class="btn btn-info btn-sm"
                                    style="width: 60px; background-color: #ff6600 !important; border-color: #ff6600 !important; color: white !important;">
                                    Notas
                                </a>

                            </div>
                        </td>

                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="10">No hay préstamos registrados</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>
<?php render_pagination($pagination ?? [], 'index.php?controller=prestamo&action=prestamosCliente&id_cliente=' . (int)$cliente_id . '&grupo_id=' . (int)$grupo_id); ?>