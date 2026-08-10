<?php

$error = $error ?? null;
$old = $old ?? [];

?>

<h5 class="mb-2">CREAR GRUPO</h5>
<hr>

<div class="row">
    <div class="col-md-8">

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES) ?>
            </div>
        <?php endif; ?>

        <form action="index.php?controller=grupo&action=store" method="POST" autocomplete="off">

            <div class="contenedor-form">

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Clave:</div>

                    <div class="col-md-8 p-2">

                        <input
                            type="text"
                            name="cve_grupo"
                            class="form-control"
                            value="<?= htmlspecialchars($old['cve_grupo'] ?? '', ENT_QUOTES) ?>"
                            readonly>

                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Apellido Paterno:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            name="paterno"
                            class="form-control mayusculas"
                            maxlength="40"
                            required
                            onkeypress="return validarLetras(event)"
                            oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ]/g, '')"
                            value="<?= htmlspecialchars($old['paterno'] ?? '', ENT_QUOTES) ?>">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Apellido Materno:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            name="materno"
                            class="form-control mayusculas"
                            maxlength="40"
                            required
                            onkeypress="return validarLetras(event)"
                            oninput="this.value = this.value.replace(/[^A-Za-zÁÉÍÓÚÜÑáéíóúüñ]/g, '')"
                            value="<?= htmlspecialchars($old['materno'] ?? '', ENT_QUOTES) ?>">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Teléfono:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            name="telefono"
                            class="form-control"
                            maxlength="10"
                            pattern="^[0-9]{10}$"
                            inputmode="numeric"
                            title="Debe contener exactamente 10 dígitos"
                            required
                            onkeypress="return validarNumeros(event)"
                            oninput="this.value = this.value.replace(/\D/g, '')"
                            value="<?= htmlspecialchars($old['telefono'] ?? '', ENT_QUOTES) ?>">
                    </div>
                </div>

            </div>

            <div class="text-center mt-4">
                <button type="submit" class="btn-green">
                    Guardar
                </button>
            </div>

        </form>

    </div>
</div>

<script>
function validarLetras(event) {
    const tecla = event.key;
    const teclasPermitidas = ['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight', 'Enter', ' '];

    if (teclasPermitidas.includes(tecla)) {
        return true;
    }

    return /^[A-Za-zÁÉÍÓÚÜÑáéíóúüñ]$/.test(tecla);
}

function validarNumeros(event) {
    const tecla = event.key;
    const teclasPermitidas = ['Backspace', 'Delete', 'Tab', 'ArrowLeft', 'ArrowRight', 'Enter'];

    if (teclasPermitidas.includes(tecla)) {
        return true;
    }

    return /^[0-9]$/.test(tecla);
}
</script>