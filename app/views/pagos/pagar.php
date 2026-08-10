<?php if (!isset($prestamo, $pago)): ?>
    <div class="alert alert-danger">No se encontró la información del pago.</div>
<?php return;
endif; ?>

<div class="titulo-con-volver">

    <h5 class="mb-0">CONFIRMAR PAGO</h5>

    <a
        href="index.php?controller=pago&action=listar&id=<?= (int)$prestamo['id'] ?>"
        class="btn btn-secondary btn-sm btn-volver-ancho">
        Volver
    </a>

</div>

<hr>

<div class="row">
    <div class="col-md-8">

        <div class="contenedor-form">

            <div class="row g-0">
                <div class="col-md-4 etiqueta-azul">Cliente:</div>
                <div class="col-md-8 p-2">
                    <?= htmlspecialchars(
                        trim($prestamo['nombre'] . ' ' . $prestamo['paterno'] . ' ' . $prestamo['materno']),
                        ENT_QUOTES,
                        'UTF-8'
                    ) ?>
                </div>
            </div>

            <div class="row g-0">
                <div class="col-md-4 etiqueta-azul">Fecha de vencimiento:</div>
                <div class="col-md-8 p-2">
                    <?= date('d/m/Y', strtotime($pago['fecha'])) ?>
                </div>
            </div>

            <div class="row g-0">
                <div class="col-md-4 etiqueta-azul">Pago programado:</div>
                <div class="col-md-8 p-2">
                    $<?= number_format($pago['monto'], 2) ?>
                </div>
            </div>

            <div class="row g-0">
                <div class="col-md-4 etiqueta-azul">Días de atraso:</div>
                <div class="col-md-8 p-2">
                    <?= (int)$pago['dias_atraso'] ?>
                </div>
            </div>

            <div class="row g-0">
                <div class="col-md-4 etiqueta-azul">Penalización:</div>
                <div class="col-md-8 p-2">
                    $<?= number_format($pago['mora_estimada'], 2) ?>
                </div>
            </div>

            <div class="row g-0">
                <div class="col-md-4 etiqueta-azul">Total a pagar:</div>
                <div class="col-md-8 p-2">
                    <strong>$<?= number_format($pago['total_a_pagar'], 2) ?></strong>
                </div>
            </div>

        </div>

        <form method="POST" class="text-center mt-4">

            <button type="submit" class="btn-green">
                Confirmar
            </button>

        </form>

    </div>
</div>