<h5 class="mb-2">USUARIOS</h5>
<hr>

<div class="d-flex justify-content-between align-items-center mb-3">

    <form class="d-flex" method="GET">

        <input
            type="hidden"
            name="controller"
            value="usuario">

        <input
            type="hidden"
            name="action"
            value="index">

        <input
            class="form-control me-2"
            type="text"
            name="q"
            placeholder="Buscar"
            value="<?= htmlspecialchars($_GET['q'] ?? '', ENT_QUOTES) ?>">

    </form>

    <a
        href="index.php?controller=usuario&action=crear"
        class="link-azul">

        Nuevo Usuario

    </a>

</div>

<div class="table-responsive">

    <table class="table table-bordered table-hover align-middle text-center table-sm tabla-compacta">

        <thead class="encabezado-verde">
            <tr>
                <th>Clave</th>
                <th>Nombre</th>
                <th>Paterno</th>
                <th>Materno</th>
                <th>Correo</th>
                <th>Teléfono</th>
                <th>Tipo</th>
                <th>Estado</th>
                <th>Acciones</th>
            </tr>
        </thead>

        <tbody>

            <?php if (!empty($usuarios)): ?>

                <?php foreach ($usuarios as $u): ?>

                    <tr>

                        <td><?= strtoupper(htmlspecialchars($u['cve_usuario'], ENT_QUOTES)) ?></td>

                        <td><?= strtoupper(htmlspecialchars($u['nombre'], ENT_QUOTES)) ?></td>

                        <td><?= strtoupper(htmlspecialchars($u['paterno'], ENT_QUOTES)) ?></td>

                        <td><?= strtoupper(htmlspecialchars($u['materno'], ENT_QUOTES)) ?></td>

                        <td><?= htmlspecialchars($u['correo'], ENT_QUOTES) ?></td>

                        <td><?= htmlspecialchars($u['telefono'], ENT_QUOTES) ?></td>

                        <td style="<?= $u['tipo'] === 'admin'
                                        ? 'background-color: #01197d; color: white; font-weight: 600;'
                                        : 'background-color: #add503; color: white; font-weight: 600;' ?>">
                            <?= $u['tipo'] === 'admin'
                                ? 'Administrador'
                                : 'Empleado' ?>
                        </td>

                        <td style="<?= $u['estado'] === 'activo'
                                        ? 'background-color: #add503; color: white; font-weight: 600;'
                                        : 'background-color: #6c757d; color: white; font-weight: 600;' ?>">
                            <?= $u['estado'] === 'activo'
                                ? 'Activo'
                                : 'Inactivo' ?>
                        </td>

                        <td>

                            <?php
                            $esUsuarioActual = ((int)$u['id'] === (int)$_SESSION['id']);

                            $puedeEditar =
                                $esUsuarioActual ||
                                (
                                    $_SESSION['tipo'] === 'admin' &&
                                    $u['tipo'] === 'empleado'
                                );
                            ?>

                            <?php if ($puedeEditar): ?>

                                <a
                                    href="index.php?controller=usuario&action=edit&id=<?= $u['id'] ?>"
                                    class="btn btn-warning btn-sm w-100">

                                    Editar

                                </a>

                            <?php endif; ?>

                        </td>

                    </tr>

                <?php endforeach; ?>

            <?php else: ?>

                <tr>
                    <td colspan="9">
                        No hay usuarios registrados
                    </td>
                </tr>

            <?php endif; ?>

        </tbody>

    </table>

</div>
<?php render_pagination($pagination ?? [], 'index.php?controller=usuario&action=index' . (!empty($_GET['q']) ? '&q=' . urlencode($_GET['q']) : '')); ?>