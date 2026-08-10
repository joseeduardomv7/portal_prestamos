<?php if (!empty($error)): ?>
    <div class="alert alert-danger">
        <?= htmlspecialchars($error, ENT_QUOTES) ?>
    </div>
<?php endif; ?>

<h5 class="mb-2">CREAR PRÉSTAMO</h5>
<hr>

<div class="row">
    <div class="col-md-8">

        <form method="POST">

            <?php if (!empty($grupo_id)): ?>

                <input
                    type="hidden"
                    name="grupo_id"
                    value="<?= (int)$grupo_id ?>">

            <?php endif; ?>

            <div class="contenedor-form">

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Cliente:
                    </div>

                    <div class="col-md-8 p-2">

                        <select
                            name="cliente"
                            class="form-select"
                            <?= $from_cliente ? 'disabled' : '' ?>
                            required>

                            <option value="" disabled <?= $id_cliente_pre == 0 ? 'selected' : '' ?>></option>

                            <?php while ($c = $clientes->fetch_assoc()): ?>

                                <option
                                    value="<?= $c['id'] ?>"
                                    <?= $id_cliente_pre == $c['id'] ? 'selected' : '' ?>>

                                    <?= htmlspecialchars(
                                        $c['cve_grupo'] . ' ' .
                                            $c['nombre'] . ' ' .
                                            $c['paterno'] . ' ' .
                                            $c['materno'],
                                        ENT_QUOTES
                                    ) ?>

                                </option>

                            <?php endwhile; ?>

                        </select>

                        <?php if ($from_cliente): ?>

                            <input
                                type="hidden"
                                name="cliente"
                                value="<?= $id_cliente_pre ?>">

                        <?php endif; ?>

                    </div>
                </div>

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        Monto:
                    </div>

                    <div class="col-md-8 p-2">

                        <input
                            type="number"
                            step="0.01"
                            min="1"
                            name="monto"
                            class="form-control"
                            required>

                    </div>

                </div>

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        Meses:
                    </div>

                    <div class="col-md-8 p-2">

                        <input
                            type="number"
                            min="1"
                            name="meses"
                            class="form-control"
                            required>

                    </div>

                </div>

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        Modalidad:
                    </div>

                    <div class="col-md-8 p-2">

                        <select
                            name="modalidad"
                            class="form-select"
                            required>

                            <option value="" selected disabled></option>

                            <?php while ($m = $modalidades->fetch_assoc()): ?>

                                <option
                                    value="<?= (int)$m['id'] ?>"
                                    data-intervalo="<?= (int)$m['dias_intervalo'] ?>">

                                    <?= htmlspecialchars(
                                        ucfirst($m['nombre']) .
                                            " ({$m['dias_intervalo']} días)",
                                        ENT_QUOTES
                                    ) ?>

                                </option>

                            <?php endwhile; ?>

                        </select>

                    </div>

                </div>

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        Fecha de Inicio:
                    </div>

                    <div class="col-md-8 p-2">

                        <input
                            type="date"
                            name="fecha_inicio"
                            class="form-control"
                            value="<?= date('Y-m-d') ?>"
                            required>

                    </div>

                </div>

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        No. Pagos:
                    </div>

                    <div class="col-md-8 p-2">

                        <input
                            type="text"
                            id="no_pagos"
                            class="form-control"
                            readonly>

                    </div>

                </div>

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        Parentesco:
                    </div>

                    <div class="col-md-8 p-2">

                        <select
                            name="parentesco"
                            class="form-select"
                            required>

                            <option value=""></option>

                            <?php while ($p = $parentescos->fetch_assoc()): ?>

                                <option value="<?= $p['id'] ?>">

                                    <?= htmlspecialchars($p['nombre'], ENT_QUOTES) ?>

                                </option>

                            <?php endwhile; ?>

                        </select>

                    </div>

                </div>

            </div>

            <div class="text-center mt-4">

                <button
                    type="submit"
                    class="btn-green">
                    Guardar
                </button>

            </div>

        </form>

    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const meses = document.querySelector('input[name="meses"]');
        const modalidad = document.querySelector('select[name="modalidad"]');
        const noPagos = document.getElementById('no_pagos');

        function actualizarPagos() {
            const m = parseInt(meses.value || '0', 10);
            const option = modalidad.options[modalidad.selectedIndex];
            const dias = option ? parseInt(option.dataset.intervalo || '0', 10) : 0;
            noPagos.value = (m > 0 && dias > 0) ? Math.max(1, Math.floor((m * 30) / dias)) : '';
        }
        meses.addEventListener('input', actualizarPagos);
        modalidad.addEventListener('change', actualizarPagos);
        actualizarPagos();
    });
</script>