<?php

$old = $old ?? [];

?>

<h5 class="mb-2">CREAR USUARIO</h5>
<hr>

<div class="row">
    <div class="col-md-8">

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES) ?>
            </div>
        <?php endif; ?>

        <form
            action="index.php?controller=usuario&action=registrar"
            method="POST">

            <div class="contenedor-form">

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Tipo:
                    </div>

                    <div class="col-md-8 p-2">

                        <?php if ($tipoSesion === 'admin'): ?>

                            <select
                                name="tipo"
                                id="tipo"
                                class="form-select">

                                <option value="admin">
                                    Administrador
                                </option>

                                <option value="empleado">
                                    Empleado
                                </option>

                            </select>

                        <?php else: ?>

                            <input
                                type="text"
                                class="form-control"
                                value="Empleado"
                                readonly>

                            <input
                                type="hidden"
                                name="tipo"
                                id="tipo"
                                value="empleado">

                        <?php endif; ?>

                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Clave:
                    </div>

                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            id="cve_usuario"
                            name="cve_usuario"
                            class="form-control mayusculas"
                            placeholder=""
                            maxlength="9"
                            readonly
                            required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Nombre:
                    </div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            id="nombre"
                            name="nombre"
                            class="form-control solo-letras mayusculas"
                            pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+"
                            title="Solo letras"
                            value="<?= htmlspecialchars($old['nombre'] ?? '', ENT_QUOTES) ?>"
                            required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Apellido Paterno:
                    </div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            id="paterno"
                            name="paterno"
                            class="form-control solo-letras mayusculas"
                            pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+"
                            title="Solo letras"
                            value="<?= htmlspecialchars($old['paterno'] ?? '', ENT_QUOTES) ?>"
                            required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Apellido Materno:
                    </div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            id="materno"
                            name="materno"
                            class="form-control solo-letras mayusculas"
                            pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+"
                            title="Solo letras"
                            value="<?= htmlspecialchars($old['materno'] ?? '', ENT_QUOTES) ?>"
                            required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Correo:
                    </div>
                    <div class="col-md-8 p-2">
                        <input
                            type="email"
                            id="correo"
                            name="correo"
                            class="form-control"
                            value="<?= htmlspecialchars($old['correo'] ?? '', ENT_QUOTES) ?>">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Teléfono:
                    </div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            id="telefono"
                            name="telefono"
                            class="form-control solo-numeros"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            value="<?= htmlspecialchars($old['telefono'] ?? '', ENT_QUOTES) ?>"
                            required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Contraseña:
                    </div>
                    <div class="col-md-8 p-2">
                        <input
                            type="password"
                            id="contrasena"
                            name="contrasena"
                            class="form-control"
                            required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Estado:
                    </div>
                    <div class="col-md-8 p-2">

                        <?php if ($tipoSesion === 'admin'): ?>

                            <select
                                name="estado"
                                id="estado"
                                class="form-select">

                                <option
                                    value="activo"
                                    <?= (($old['estado'] ?? 'activo') === 'activo') ? 'selected' : '' ?>>
                                    Activo
                                </option>

                                <option
                                    value="inactivo"
                                    <?= (($old['estado'] ?? '') === 'inactivo') ? 'selected' : '' ?>>
                                    Inactivo
                                </option>

                            </select>

                        <?php else: ?>

                            <input
                                type="text"
                                class="form-control"
                                value="Activo"
                                readonly>

                            <input
                                type="hidden"
                                name="estado"
                                value="activo">

                        <?php endif; ?>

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