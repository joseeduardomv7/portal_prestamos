<h5 class="mb-2">CREAR CLIENTE</h5>
<hr>

<div class="row">
    <div class="col-md-8">

        <?php if (!empty($error)): ?>
            <div class="alert alert-danger">
                <?= $error ?>
            </div>
        <?php endif; ?>

        <form action="index.php?controller=cliente&action=store" method="POST" enctype="multipart/form-data">

            <div class="contenedor-form">

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Clave:</div>
                    <div class="col-md-8 p-2">

                        <select
                            name="cve_grupo"
                            class="form-select"
                            required
                            onchange="window.location.href='index.php?controller=cliente&action=crear&cve_grupo=' + this.value">

                            <option value=""></option>

                            <?php foreach ($grupos as $grp): ?>

                                <option
                                    value="<?= $grp['cve_grupo'] ?>"
                                    <?= (isset($_GET['cve_grupo']) && $_GET['cve_grupo'] == $grp['cve_grupo']) ? 'selected' : '' ?>>

                                    <?= $grp['cve_grupo'] . " - " . $grp['paterno'] . " " . $grp['materno'] ?>

                                </option>

                            <?php endforeach; ?>

                        </select>

                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Nombre:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            name="nombre"
                            class="form-control solo-letras mayusculas"
                            required
                            pattern="[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+"
                            title="Solo letras">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Apellido Paterno:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            name="paterno"
                            class="form-control solo-letras mayusculas"
                            required
                            value="<?= $datosGrupo['paterno'] ?? '' ?>">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Apellido Materno:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            name="materno"
                            class="form-control solo-letras mayusculas"
                            required
                            value="<?= $datosGrupo['materno'] ?? '' ?>">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Género:</div>
                    <div class="col-md-8 p-2">
                        <select name="genero" class="form-select" required>
                            <option value=""></option>
                            <option value="masculino">MASCULINO</option>
                            <option value="femenino">FEMENINO</option>
                            <option value="otro">OTRO</option>
                        </select>
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Correo:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="email"
                            name="correo"
                            class="form-control">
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
                            required
                            value="<?= $datosGrupo['telefono'] ?? '' ?>">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Dirección:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="text"
                            name="direccion"
                            class="form-control mayusculas">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">Foto:</div>
                    <div class="col-md-8 p-2">
                        <input
                            type="file"
                            name="foto"
                            class="form-control">
                    </div>
                </div>

                <div class="row g-0">
                    <div class="col-md-4 etiqueta-azul">INE Frente:</div>
                    <div class="col-md-8 p-2">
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
                            <option value="activo">Activo</option>
                            <option value="inactivo">Inactivo</option>
                        </select>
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