<h5 class="mb-2">EDITAR CLIENTE</h5>
<hr>

<div class="row">
    <div class="col-md-8">

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="index.php?controller=cliente&action=update" method="POST" enctype="multipart/form-data">

            <input type="hidden" name="id" value="<?= $cliente['id']; ?>">

            <div class="contenedor-form">

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Clave de Grupo:
                    </div>

                    <div class="col-md-8 p-2">

                        <input
                            type="text"
                            class="form-control"
                            value="<?= htmlspecialchars($cliente['cve_grupo'], ENT_QUOTES); ?>"
                            readonly>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Nombre:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            name="nombre"
                            class="form-control solo-letras mayusculas"
                            pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+"
                            title="Solo letras"
                            value="<?= htmlspecialchars($cliente['nombre'], ENT_QUOTES); ?>"
                            required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Apellido Paterno:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            name="paterno"
                            class="form-control solo-letras mayusculas"
                            pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+"
                            title="Solo letras"
                            value="<?= htmlspecialchars($cliente['paterno'], ENT_QUOTES); ?>"
                            required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Apellido Materno:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            name="materno"
                            class="form-control solo-letras mayusculas"
                            pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+"
                            title="Solo letras"
                            value="<?= htmlspecialchars($cliente['materno'], ENT_QUOTES); ?>"
                            required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Género:</div>
                    <div class="col-md-8 p-2">
                        <select name="genero" class="form-select" required>
                            <option value=""></option>
                            <option value="masculino" <?= $cliente['genero'] == 'masculino' ? 'selected' : '' ?>>
                                MASCULINO
                            </option>
                            <option value="femenino" <?= $cliente['genero'] == 'femenino' ? 'selected' : '' ?>>
                                FEMENINO
                            </option>
                            <option value="otro" <?= $cliente['genero'] == 'otro' ? 'selected' : '' ?>>
                                OTRO
                            </option>
                        </select>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Correo:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="email"
                            name="correo"
                            class="form-control"
                            value="<?= htmlspecialchars($cliente['correo'], ENT_QUOTES); ?>">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Teléfono:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            name="telefono"
                            class="form-control solo-numeros"
                            maxlength="10"
                            pattern="[0-9]{10}"
                            value="<?= htmlspecialchars($cliente['telefono'], ENT_QUOTES); ?>"
                            required>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Dirección:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            name="direccion"
                            class="form-control mayusculas"
                            value="<?= htmlspecialchars($cliente['direccion'], ENT_QUOTES); ?>">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Foto:</div>
                    <div class="col-md-8 p-2">

                        <?php if (!empty($cliente['foto'])): ?>
                            <div class="mb-2">
                                <a
                                    href="<?= htmlspecialchars($cliente['foto'], ENT_QUOTES); ?>"
                                    target="_blank">
                                    Ver Foto del Cliente
                                </a>
                            </div>
                        <?php endif; ?>

                        <input
                            type="file"
                            name="foto"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp">

                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">INE Frente:</div>
                    <div class="col-md-8 p-2">
                        <?php if (!empty($cliente['ine_frente'])): ?>
                            <div class="mb-2">
                                <a
                                    href="<?= htmlspecialchars($cliente['ine_frente'], ENT_QUOTES); ?>"
                                    target="_blank">
                                    Ver INE Frente
                                </a>
                            </div>
                        <?php endif; ?>
                        <input
                            type="file"
                            name="ine_frente"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp,.pdf">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">INE Reverso:</div>
                    <div class="col-md-8 p-2">
                        <?php if (!empty($cliente['ine_reverso'])): ?>
                            <div class="mb-2">
                                <a
                                    href="<?= htmlspecialchars($cliente['ine_reverso'], ENT_QUOTES); ?>"
                                    target="_blank">
                                    Ver INE Reverso
                                </a>
                            </div>
                        <?php endif; ?>
                        <input
                            type="file"
                            name="ine_reverso"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp,.pdf">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">
                        Comprobante de Domicilio:
                    </div>

                    <div class="col-md-8 p-2">

                        <?php if (!empty($cliente['comprobante_domicilio'])): ?>

                            <div class="mb-2">
                                <a
                                    href="<?= htmlspecialchars($cliente['comprobante_domicilio'], ENT_QUOTES); ?>"
                                    target="_blank">
                                    Ver Comprobante de Domicilio
                                </a>
                            </div>

                        <?php endif; ?>

                        <input
                            type="file"
                            name="comprobante_domicilio"
                            class="form-control"
                            accept=".jpg,.jpeg,.png,.webp,.pdf">

                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Estado:</div>
                    <div class="col-md-8 p-2">
                        <select name="estado" class="form-select">
                            <option value="activo" <?= $cliente['estado'] == 'activo' ? 'selected' : '' ?>>
                                Activo
                            </option>
                            <option value="inactivo" <?= $cliente['estado'] == 'inactivo' ? 'selected' : '' ?>>
                                Inactivo
                            </option>
                        </select>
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