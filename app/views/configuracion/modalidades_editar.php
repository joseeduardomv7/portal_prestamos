<?php if (!empty($alerta)): ?><?= $alerta ?><?php endif; ?>
<h5 class="mb-2">EDITAR MODALIDAD DE PAGO</h5>
<hr>
<div class="row g-4 align-items-start">
    <div class="col-lg-6">
        <form method="POST" autocomplete="off">
            <div class="contenedor-form">
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Nombre:</div>
                    <div class="col-md-8 p-2"><input type="text" name="nombre" class="form-control" required value="<?= htmlspecialchars($modalidad['nombre'], ENT_QUOTES) ?>"></div>
                </div>
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Días:</div>
                    <div class="col-md-8 p-2"><input type="number" name="dias_intervalo" class="form-control" min="1" required value="<?= (int)$modalidad['dias_intervalo'] ?>"></div>
                </div>
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Descripción:</div>
                    <div class="col-md-8 p-2"><textarea name="descripcion" class="form-control" rows="3"><?= htmlspecialchars($modalidad['descripcion'] ?? '', ENT_QUOTES) ?></textarea></div>
                </div>
            </div>
            <div class="text-center mt-4"><button type="submit" class="btn-green">Actualizar</button></div>
        </form>
    </div>
</div>