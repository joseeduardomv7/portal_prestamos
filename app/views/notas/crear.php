<?php

$error = $error ?? null;

$cliente_id  = (int)($cliente_id ?? 0);
$prestamo_id = (int)($prestamo_id ?? 0);

?>

<h5 class="mb-2">NUEVA NOTA</h5>
<hr>

<div class="row">
    <div class="col-md-8">

        <?php if (!empty($error)): ?>

            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES) ?>
            </div>

        <?php endif; ?>

        <form
            action="index.php?controller=nota&action=store"
            method="POST"
            autocomplete="off">

            <input
                type="hidden"
                name="csrf_token"
                value="<?= htmlspecialchars($this->csrfToken(), ENT_QUOTES) ?>">

            <input
                type="hidden"
                name="cliente_id"
                value="<?= $cliente_id ?>">

            <?php if ($prestamo_id > 0): ?>

                <input
                    type="hidden"
                    name="prestamo_id"
                    value="<?= $prestamo_id ?>">

            <?php endif; ?>

            <div class="contenedor-form">

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        Nota:
                    </div>

                    <div class="col-md-8 p-2">

                        <textarea
                            name="nota"
                            class="form-control"
                            rows="7"
                            maxlength="5000"
                            required></textarea>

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