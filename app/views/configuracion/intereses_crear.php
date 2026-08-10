<?php if (!empty($alerta)): ?>
    <?= $alerta ?>
<?php endif; ?>

<h5 class="mb-2">CREAR REGLA DE INTERÉS</h5>
<hr>

<div class="row g-4 align-items-start">
    <div class="col-lg-6">
        <form method="POST" autocomplete="off">
            <div class="contenedor-form">
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Monto mínimo:</div>
                    <div class="col-md-8 p-2">
                        <input type="number" name="monto_minimo" class="form-control" step="0.01" min="0" required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Monto máximo:</div>
                    <div class="col-md-8 p-2">
                        <input type="number" name="monto_maximo" class="form-control" step="0.01" min="0" placeholder="Dejar vacío = sin límite">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Meses mínimo:</div>
                    <div class="col-md-8 p-2">
                        <input type="number" name="meses_minimo" class="form-control" min="1" required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Meses máximo:</div>
                    <div class="col-md-8 p-2">
                        <input type="number" name="meses_maximo" class="form-control" min="1" placeholder="Dejar vacío = sin límite">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Porcentaje:</div>
                    <div class="col-md-8 p-2">
                        <input type="number" name="porcentaje" class="form-control" step="0.01" min="0" max="100" required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Descripción:</div>
                    <div class="col-md-8 p-2">
                        <textarea name="descripcion" class="form-control" rows="2"></textarea>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn-green">Guardar</button>
            </div>
        </form>
    </div>
</div>