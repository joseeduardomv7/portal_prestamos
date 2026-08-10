<h5 class="mb-2">EDITAR GRUPO</h5>
<hr>

<div class="row">
    <div class="col-md-8">

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES) ?>
            </div>
        <?php endif; ?>

        <form action="index.php?controller=grupo&action=update" method="POST" autocomplete="off">

            <input type="hidden" name="id" value="<?= (int)$grupo['id'] ?>">

            <div class="contenedor-form">

                <div class="row g-0 align-items-stretch">
                    <div class="col-md-4 etiqueta-azul d-flex align-items-center justify-content-end">
                        Clave de Grupo:
                    </div>
                    <div class="col-md-8 p-2 d-flex align-items-center">
                        <input
                            type="text"
                            class="form-control"
                            value="<?= htmlspecialchars($grupo['cve_grupo'], ENT_QUOTES) ?>"
                            readonly>
                    </div>
                </div>

                <div class="row g-0 align-items-stretch">
                    <div class="col-md-4 etiqueta-azul d-flex align-items-center justify-content-end">
                        Apellido Paterno:
                    </div>
                    <div class="col-md-8 p-2 d-flex align-items-center">
                        <input
                            type="text"
                            id="paterno"
                            name="paterno"
                            class="form-control mayusculas"
                            maxlength="40"
                            required
                            autocomplete="family-name"
                            value="<?= htmlspecialchars($grupo['paterno'], ENT_QUOTES) ?>">
                    </div>
                </div>

                <div class="row g-0 align-items-stretch">
                    <div class="col-md-4 etiqueta-azul d-flex align-items-center justify-content-end">
                        Apellido Materno:
                    </div>
                    <div class="col-md-8 p-2 d-flex align-items-center">
                        <input
                            type="text"
                            id="materno"
                            name="materno"
                            class="form-control mayusculas"
                            maxlength="40"
                            required
                            autocomplete="family-name"
                            value="<?= htmlspecialchars($grupo['materno'], ENT_QUOTES) ?>">
                    </div>
                </div>

                <div class="row g-0 align-items-stretch">
                    <div class="col-md-4 etiqueta-azul d-flex align-items-center justify-content-end">
                        Teléfono:
                    </div>
                    <div class="col-md-8 p-2 d-flex align-items-center">
                        <input
                            type="text"
                            id="telefono"
                            name="telefono"
                            class="form-control"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            inputmode="numeric"
                            title="Debe contener exactamente 10 dígitos"
                            required
                            autocomplete="tel"
                            value="<?= htmlspecialchars($grupo['telefono'], ENT_QUOTES) ?>">
                    </div>
                </div>

            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn-green" id="btnSubmit">
                    Actualizar
                </button>
            </div>

        </form>
    </div>
</div>