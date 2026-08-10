<?php if (!empty($alerta)): ?><?= $alerta ?><?php endif; ?>
<h5 class="mb-2">EDITAR REGLA DE INTERÉS</h5>
<hr>
<div class="row g-4 align-items-start">
    <div class="col-lg-6">
        <form method="POST" autocomplete="off">
            <div class="contenedor-form">
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Monto mínimo:</div>
                    <div class="col-md-8 p-2"><input type="number" name="monto_minimo" class="form-control" step="0.01" min="0" required value="<?= htmlspecialchars((string)$regla['monto_minimo'], ENT_QUOTES) ?>"></div>
                </div>
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Monto máximo:</div>
                    <div class="col-md-8 p-2"><input type="number" name="monto_maximo" class="form-control" step="0.01" min="0" placeholder="Dejar vacío = sin límite" value="<?= $regla['monto_maximo'] === null ? '' : htmlspecialchars((string)$regla['monto_maximo'], ENT_QUOTES) ?>"></div>
                </div>
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Meses mínimo:</div>
                    <div class="col-md-8 p-2"><input type="number" name="meses_minimo" class="form-control" min="1" required value="<?= (int)$regla['meses_minimo'] ?>"></div>
                </div>
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Meses máximo:</div>
                    <div class="col-md-8 p-2"><input type="number" name="meses_maximo" class="form-control" min="1" placeholder="Dejar vacío = sin límite" value="<?= $regla['meses_maximo'] === null ? '' : (int)$regla['meses_maximo'] ?>"></div>
                </div>
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Porcentaje:</div>
                    <div class="col-md-8 p-2"><input type="number" name="porcentaje" class="form-control" step="0.01" min="0" max="100" required value="<?= htmlspecialchars((string)$regla['porcentaje'], ENT_QUOTES) ?>"></div>
                </div>
                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Descripción:</div>
                    <div class="col-md-8 p-2"><textarea name="descripcion" class="form-control" rows="2"><?= htmlspecialchars($regla['descripcion'] ?? '', ENT_QUOTES) ?></textarea></div>
                </div>
            </div>
            <div class="text-center mt-4"><button type="submit" class="btn-green">Actualizar</button></div>
        </form>
    </div>
</div>