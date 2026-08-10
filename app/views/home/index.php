<h4>Bienvenid@</h4>
<hr>

<?php if (!empty($usuario_actual)): ?>

    <?php
    $tipoUsuario = [
        'admin' => 'Administrador',
        'empleado' => 'Empleado'
    ];

    $estadoUsuario = [
        'activo' => 'Activo',
        'inactivo' => 'Inactivo'
    ];
    ?>

    <div class="card border-0" style="margin-left:-16px;">
        <div class="card-body py-1">

            <div class="row">

                <div class="col-md-6">

                    <p>
                        <strong>Clave:</strong>
                        <?= htmlspecialchars($usuario_actual['cve_usuario'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p>
                        <strong>Nombre:</strong>
                        <?= htmlspecialchars(
                            trim(
                                $usuario_actual['nombre'] . ' ' .
                                    $usuario_actual['paterno'] . ' ' .
                                    $usuario_actual['materno']
                            ),
                            ENT_QUOTES,
                            'UTF-8'
                        ) ?>
                    </p>

                    <p>
                        <strong>Correo:</strong>
                        <?= htmlspecialchars($usuario_actual['correo'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p>
                        <strong>Teléfono:</strong>
                        <?= htmlspecialchars($usuario_actual['telefono'], ENT_QUOTES, 'UTF-8') ?>
                    </p>

                    <p>
                        <strong>Tipo:</strong>
                        <?= $tipoUsuario[$usuario_actual['tipo']] ?? 'Desconocido' ?>
                    </p>

                    <p>
                        <strong>Estado:</strong>
                        <?= $estadoUsuario[$usuario_actual['estado']] ?? 'Desconocido' ?>
                    </p>

                </div>

                <div class="col-md-6">

                    <div class="row">

                        <div class="col-md-6">

                            <div class="card stats-card text-center mb-2 clientes_interes-card">
                                <div class="card-body">
                                    <h6>Clientes Activos</h6>
                                    <h3><?= $clientes_activos ?> de <?= $clientes_total ?></h3>
                                </div>
                            </div>

                            <div class="card stats-card text-center mb-2 clientes_interes-card">
                                <div class="card-body">
                                    <h6>Total Prestado</h6>
                                    <h3>$<?= number_format($total_prestado, 2) ?></h3>
                                </div>
                            </div>

                            <div class="card stats-card text-center mb-2 clientes_interes-card">
                                <div class="card-body">
                                    <h6>Capital Inicial</h6>
                                    <h3>$<?= number_format($capital_inicial, 2) ?></h3>
                                </div>
                            </div>


                        </div>

                        <div class="col-md-6">

                            <div class="card stats-card text-center mb-2">
                                <div class="card-body">
                                    <h6>Préstamos Activos</h6>
                                    <h3><?= $prestamos_activos ?> de <?= $prestamos_total ?></h3>
                                </div>
                            </div>

                            <div class="card stats-card text-center mt-2">
                                <div class="card-body">
                                    <h6>Proyección de Interés</h6>
                                    <h3>$<?= number_format($interes_proyectado, 2) ?></h3>
                                </div>
                            </div>

                            <div class="card stats-card text-center mt-2">
                                <div class="card-body">
                                    <h6>Capital Disponible</h6>
                                    <h3>$<?= number_format($capital_disponible, 2) ?></h3>
                                </div>
                            </div>

                        </div>

                    </div>

                </div>

            </div>

        </div>
    </div>

<?php endif; ?>

<p>
    El COLEGIO MUÑOZ te da la bienvenida al Portal de Préstamos
    Académicos, donde podrás administrar usuarios, clientes y
    préstamos del sistema de manera eficiente y segura.
</p>

<div class="alert alert-primary mt-4">
    SELECCIONA UNA OPCIÓN DEL MENÚ LATERAL PARA COMENZAR.
</div>