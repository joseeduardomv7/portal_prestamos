<h5 class="mb-2">CLIENTES</h5>
<hr>

<div class="d-flex justify-content-between align-items-center mb-3">

    <form class="d-flex" action="index.php" method="GET">
        <input type="hidden" name="controller" value="cliente">
        <input type="hidden" name="action" value="index">

        <input
            class="form-control me-2"
            type="text"
            name="q"
            placeholder="Buscar"
            value="<?= isset($_GET['q']) ? htmlspecialchars($_GET['q'], ENT_QUOTES) : ''; ?>">
    </form>

    <a href="index.php?controller=cliente&action=crear" class="link-azul">
        Nuevo Cliente
    </a>

</div>

<div class="table-responsive">

    <table class="table table-bordered table-hover align-middle text-center table-sm tabla-compacta">

        <thead class="encabezado-verde">
            <tr>
                <th>Foto</th>
                <th>Clave</th>
                <th>Nombre</th>
                <th>Paterno</th>
                <th>Materno</th>
                <th>Género</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>INE</th>
                <th>C.Domicilio</th>
                <th>Dirección</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($clientes)): ?>

                <?php foreach ($clientes as $c): ?>

                    <tr>

                        <td class="p-0">
                            <?php if (!empty($c['foto'])): ?>
                                <img
                                    src="<?= htmlspecialchars($c['foto'], ENT_QUOTES); ?>"
                                    width="100%"
                                    height="100%"
                                    style="object-fit: cover; display: block;">
                            <?php else: ?>

                            <?php endif; ?>
                        </td>

                        <td><?= htmlspecialchars($c['cve_grupo'], ENT_QUOTES); ?></td>

                        <td><?= strtoupper(htmlspecialchars($c['nombre'], ENT_QUOTES)); ?></td>

                        <td><?= strtoupper(htmlspecialchars($c['paterno'], ENT_QUOTES)); ?></td>

                        <td><?= strtoupper(htmlspecialchars($c['materno'], ENT_QUOTES)); ?></td>

                        <td>
                            <?php
                            if ($c['genero'] == 'masculino') {
                                echo 'M';
                            } elseif ($c['genero'] == 'femenino') {
                                echo 'F';
                            } else {
                                echo 'Otro';
                            }
                            ?>
                        </td>

                        <td><?= htmlspecialchars($c['correo'], ENT_QUOTES); ?></td>

                        <td><?= htmlspecialchars($c['telefono'], ENT_QUOTES); ?></td>

                        <td>
                            <?php if (!empty($c['ine_frente']) && !empty($c['ine_reverso'])): ?>
                                <a
                                    href="<?= htmlspecialchars($c['ine_reverso'], ENT_QUOTES); ?>"
                                    target="_blank"
                                    onclick="window.open('<?= htmlspecialchars($c['ine_frente'], ENT_QUOTES); ?>', '_blank');">
                                    Cargado
                                </a>
                            <?php else: ?>
                                No Cargado
                            <?php endif; ?>
                        </td>

                        <td>
                            <?php if (!empty($c['comprobante_domicilio'])): ?>
                                <a
                                    href="<?= htmlspecialchars($c['comprobante_domicilio'], ENT_QUOTES); ?>"
                                    target="_blank">
                                    Cargado
                                </a>
                            <?php else: ?>
                                No Cargado
                            <?php endif; ?>
                        </td>

                        <td><?= strtoupper(htmlspecialchars($c['direccion'], ENT_QUOTES)); ?></td>

                        <td style="<?= $c['estado'] === 'activo'
                                        ? 'background-color: #add503; color: white; font-weight: 600;'
                                        : 'background-color: #6c757d; color: white; font-weight: 600;' ?>">
                            <?= $c['estado'] === 'activo'
                                ? 'Activo'
                                : 'Inactivo'; ?>
                        </td>

                        <td>
                            <div class="d-flex justify-content-center gap-1">

                                <a
                                    href="index.php?controller=cliente&action=editar&id=<?= $c['id']; ?>"
                                    class="btn btn-warning btn-sm w-100">
                                    Editar
                                </a>

                                <a href="index.php?controller=nota&action=crear&cliente_id=<?= (int)$c['id'] ?>"
                                    class="btn btn-sm w-100"
                                    style="background-color: #ff6600 !important; border-color: #ff6600 !important; color: white !important;">
                                    Notas
                                </a>

                                <?php if (!empty($c['puede_eliminarse'])): ?>

                                    <button
                                        type="button"
                                        class="btn btn-danger btn-sm w-100"
                                        onclick="mostrarConfirmacionCliente(<?= (int)$c['id']; ?>)">
                                        Eliminar
                                    </button>

                                <?php endif; ?>

                            </div>
                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="13">
                        No hay clientes registrados
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

    <div id="confirmBox" class="confirm-overlay">
        <div class="confirm-content">
            <p>¿Seguro que deseas eliminar este cliente?</p>

            <div class="d-flex justify-content-center gap-2">

                <button
                    class="btn btn-secondary btn-sm"
                    onclick="cerrarConfirmacionCliente()">
                    Cancelar
                </button>

                <a
                    href="#"
                    id="confirmLink"
                    class="btn btn-danger btn-sm">
                    Eliminar
                </a>

            </div>
        </div>
    </div>

    <div id="errorBoxCliente" class="confirm-overlay">
        <div class="confirm-content">

            <p>
                Este cliente tiene préstamos registrados y no puede eliminarse.
            </p>

            <div class="text-center">
                <button
                    class="btn btn-secondary btn-sm"
                    onclick="cerrarErrorCliente()">
                    Cerrar
                </button>
            </div>

        </div>
    </div>

</div>
<?php render_pagination($pagination ?? [], 'index.php?controller=cliente&action=crear' . (!empty($_GET['q']) ? '&q=' . urlencode($_GET['q']) : '')); ?>