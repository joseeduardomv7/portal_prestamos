<h5 class="mb-2">
    <?= !empty($esPerfil) ? 'EDITAR PERFIL' : 'EDITAR USUARIO' ?>
</h5>
<hr>

<div class="row">
    <div class="col-md-8">

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= htmlspecialchars($error, ENT_QUOTES) ?>
            </div>
        <?php endif; ?>

        <form
            method="POST"
            action="index.php?controller=usuario&action=update">

            <input type="hidden" name="id" value="<?= $usuario['id'] ?>">

            <div class="contenedor-form">

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Tipo:
                    </div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            class="form-control"
                            value="<?= $usuario['tipo'] == 'admin' ? 'Administrador' : 'Empleado' ?>"
                            readonly>
                    </div>
                </div>

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        Clave:
                    </div>

                    <div class="col-md-8 p-2">

                        <input
                            type="text"
                            class="form-control"
                            value="<?= htmlspecialchars($usuario['cve_usuario']) ?>"
                            readonly>

                    </div>
                </div>

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        Nombre:
                    </div>

                    <div class="col-md-8 p-2">

                        <input
                            type="text"
                            name="nombre"
                            class="form-control solo-letras mayusculas"
                            value="<?= htmlspecialchars($usuario['nombre'], ENT_QUOTES) ?>"
                            pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+"
                            title="Solo letras"
                            required
                            maxlength="50">

                    </div>
                </div>

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        Apellido Paterno:
                    </div>

                    <div class="col-md-8 p-2">

                        <input
                            type="text"
                            name="paterno"
                            class="form-control solo-letras mayusculas"
                            value="<?= htmlspecialchars($usuario['paterno'], ENT_QUOTES) ?>"
                            pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+"
                            title="Solo letras"
                            required
                            maxlength="50">

                    </div>
                </div>

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        Apellido Materno:
                    </div>

                    <div class="col-md-8 p-2">

                        <input
                            type="text"
                            name="materno"
                            class="form-control solo-letras mayusculas"
                            value="<?= htmlspecialchars($usuario['materno'], ENT_QUOTES) ?>"
                            pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+"
                            title="Solo letras"
                            required
                            maxlength="50">

                    </div>
                </div>

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        Correo:
                    </div>

                    <div class="col-md-8 p-2">

                        <input
                            type="email"
                            name="correo"
                            class="form-control"
                            value="<?= htmlspecialchars($usuario['correo']) ?>">

                    </div>
                </div>

                <div class="row g-0">

                    <div class="col-md-4 etiqueta-azul">
                        Teléfono:
                    </div>

                    <div class="col-md-8 p-2">

                        <input
                            type="text"
                            name="telefono"
                            class="form-control solo-numeros"
                            value="<?= htmlspecialchars($usuario['telefono'], ENT_QUOTES) ?>"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            required>

                    </div>

                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Nueva contraseña:
                    </div>
                    <div class="col-md-8 p-2">
                        <input type="password"
                            name="nueva_contrasena"
                            class="form-control"
                            placeholder="Dejar vacío para no cambiar">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Estado:</div>
                    <div class="col-md-8 p-2">

                        <?php if ($usuario['tipo'] === 'admin'): ?>

                            <input
                                type="text"
                                class="form-control"
                                value="Activo"
                                readonly>

                            <input type="hidden" name="estado" value="activo">

                        <?php elseif ($tipoSesion === 'admin'): ?>

                            <select name="estado" class="form-select">
                                <option value="activo" <?= $usuario['estado'] == "activo" ? "selected" : "" ?>>Activo</option>
                                <option value="inactivo" <?= $usuario['estado'] == "inactivo" ? "selected" : "" ?>>Inactivo</option>
                            </select>

                        <?php else: ?>

                            <input
                                type="text"
                                class="form-control"
                                value="<?= ucfirst($usuario['estado']) ?>"
                                readonly>

                            <input type="hidden" name="estado" value="<?= $usuario['estado'] ?>">

                        <?php endif; ?>

                    </div>
                </div>

            </div>

            <div class="text-center mt-4">

                <button type="submit" class="btn-green">
                    Actualizar
                </button>

            </div>

        </form>

    </div>
</div>