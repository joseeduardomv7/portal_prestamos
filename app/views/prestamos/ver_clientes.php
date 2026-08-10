<h5 class="mb-2">PRÉSTAMOS DEL GRUPO</h5>
<hr>

<div class="d-flex justify-content-between align-items-center mb-3">

    <form class="d-flex" action="index.php" method="GET">
        <input type="hidden" name="controller" value="prestamo">
        <input type="hidden" name="action" value="ver_clientes">
        <input type="hidden" name="id" value="<?= $grupo_id ?>">

        <input
            class="form-control me-2"
            type="text"
            name="q"
            placeholder="Buscar"
            value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q'], ENT_QUOTES) : '' ?>">
    </form>

    <a
        href="index.php?controller=prestamo&action=crear&grupo_id=<?= (int)$grupo_id ?>"
        class="link-azul">
        Nuevo Préstamo
    </a>

</div>

<div class="table-responsive">

    <table class="table table-bordered table-hover align-middle text-center table-sm tabla-compacta">

        <thead class="encabezado-verde">
            <tr>
                <th>Clave</th>
                <th>Cliente</th>
                <th>Acción</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($clientes)): ?>

                <?php foreach ($clientes as $c): ?>
                    <tr>

                        <td><?= htmlspecialchars($c['cve_grupo'], ENT_QUOTES) ?></td>

                        <td>
                            <?= htmlspecialchars(
                                $c['nombre'] . ' ' . $c['paterno'] . ' ' . $c['materno'],
                                ENT_QUOTES
                            ) ?>
                        </td>

                        <td>
                            <a href="index.php?controller=prestamo&action=prestamosCliente&id_cliente=<?= $c['id'] ?>&grupo_id=<?= $grupo_id ?>"
                                class="btn btn-warning btn-sm w-100">
                                Ver
                            </a>
                        </td>

                    </tr>
                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="3">No hay clientes</td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>
<?php render_pagination($pagination ?? [], 'index.php?controller=prestamo&action=ver_clientes&id=' . (int)$grupo_id . (!empty($_GET['q']) ? '&q=' . urlencode($_GET['q']) : '')); ?>