<?php if (!empty($alerta)): ?>
    <?= $alerta ?>
<?php endif; ?>

<h5 class="mb-2">CREAR REGLA DE PENALIZACIÓN</h5>
<hr>

<div class="row g-4 align-items-start">
    <div class="col-lg-6">
        <form method="POST" autocomplete="off">
            <div class="contenedor-form">
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Nombre:</div>
                    <div class="col-md-8 p-2">
                        <input type="text" name="nombre" class="form-control" required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Días mínimo:</div>
                    <div class="col-md-8 p-2">
                        <input type="number" name="dias_atraso_minimo" class="form-control" min="0" required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Días máximo:</div>
                    <div class="col-md-8 p-2">
                        <input type="number" name="dias_atraso_maximo" class="form-control" min="1" placeholder="Dejar vacío = sin límite">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Interés %:</div>
                    <div class="col-md-8 p-2">
                        <input type="number" name="porcentaje_interes" class="form-control" step="0.01" min="0" max="100" value="0">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Monto fijo:</div>
                    <div class="col-md-8 p-2">
                        <input type="number" name="monto_fijo" class="form-control" step="0.01" min="0" value="0">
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