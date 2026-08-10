<h5 class="mb-2">PRÉSTAMOS</h5>
<hr>

<div class="d-flex justify-content-between align-items-center mb-3">

    <form class="d-flex" action="index.php" method="GET">

        <input type="hidden" name="controller" value="prestamo">
        <input type="hidden" name="action" value="listar">

        <input
            class="form-control me-2"
            type="text"
            name="q"
            placeholder="Buscar"
            value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q'], ENT_QUOTES) : '' ?>">

    </form>

    <a href="index.php?controller=prestamo&action=crear" class="link-azul">
        Nuevo Préstamo
    </a>

</div>

<div class="table-responsive">

    <table class="table table-bordered table-hover align-middle text-center table-sm tabla-compacta">

        <thead class="encabezado-verde">
            <tr>
                <th>Grupo</th>
                <th style="width: 80px;">Acción</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($res)): ?>

                <?php foreach ($res as $r): ?>

                    <tr>

                        <td>
                            <?= htmlspecialchars(
                                $r['cve_grupo'] . ' ' . $r['apellidos'],
                                ENT_QUOTES
                            ) ?>
                        </td>

                        <td>

                            <a
                                href="index.php?controller=prestamo&action=ver_clientes&id=<?= $r['grupo_id'] ?>"
                                class="btn btn-warning btn-sm w-100">

                                Ver

                            </a>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>

                    <td colspan="2" class="text">
                        No hay préstamos registrados
                    </td>

                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>
<?php render_pagination($pagination ?? [], 'index.php?controller=prestamo&action=listar' . (!empty($_GET['q']) ? '&q=' . urlencode($_GET['q']) : '')); ?>