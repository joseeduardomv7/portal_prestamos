<?php if (!empty($alerta)): ?>
    <?= $alerta ?>
<?php endif; ?>

<h5 class="mb-2">CAPITAL INICIAL</h5>
<hr>

<div class="row g-4 align-items-start">
    <div class="col-lg-6">
        <form method="POST" autocomplete="off">
            <div class="contenedor-form">
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Capital inicial:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="number"
                            name="capital_inicial"
                            class="form-control"
                            step="0.01"
                            min="0"
                            value="<?= number_format($capital_inicial, 2, '.', '') ?>"
                            required>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn-green">Guardar</button>
            </div>
        </form>
    </div>
</div>