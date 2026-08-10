<?php if (!empty($alerta)): ?>
    <?= $alerta ?>
<?php endif; ?>

<h5 class="mb-2">CREAR MODALIDAD DE PAGO</h5>
<hr>

<div class="row g-4 align-items-start">
    <div class="col-lg-6">
        <form method="POST" autocomplete="off">
            <div class="contenedor-form">
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Nombre:</div>
                    <div class="col-md-8 p-2">
                        <input type="text" name="nombre" class="form-control" placeholder="ej: Semanal, Quincenal, Mensual" required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Días:</div>
                    <div class="col-md-8 p-2">
                        <input type="number" name="dias_intervalo" class="form-control" min="1" placeholder="ej: 7, 15, 30" required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Descripción:</div>
                    <div class="col-md-8 p-2">
                        <textarea name="descripcion" class="form-control" rows="3"></textarea>
                    </div>
                </div>
            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn-green">Guardar</button>
            </div>
        </form>
    </div>
</div>