<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Colegio Muñoz | Portal de Préstamos Académicos</title>

    <link rel="icon" type="image/png" href="assets/img/icon.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

    <link rel="stylesheet" href="assets/css/login.css">
</head>

<body>

    <div class="main-container">

        <div class="top-header d-flex justify-content-between align-items-center">

            <div>
                <img src="assets/img/logo.png" alt="Logo Colegio Muñoz" style="height:70px;">
            </div>

            <div class="top-title">
                PORTAL DE PRÉSTAMOS ACADÉMICOS
            </div>

        </div>

        <div class="blue-bar"></div>

        <div class="login-box shadow-sm">

            <div class="login-header">
                ACCESO
            </div>

            <div class="login-body">

                <?php if (!empty($error)): ?>
                    <div class="alert alert-danger text-center py-2">
                        <?= htmlspecialchars($error, ENT_QUOTES, 'UTF-8') ?>
                    </div>
                <?php endif; ?>

                <form action="index.php?controller=auth&action=login" method="POST">

                    <div class="mb-3 row align-items-center g-1">

                        <label
                            for="cve_usuario"
                            class="col-sm-3 col-form-label text-end pe-2 fw-normal text-nowrap">
                            Clave:
                        </label>

                        <div class="col-sm-9">

                            <input
                                type="text"
                                id="cve_usuario"
                                name="cve_usuario"
                                class="form-control"
                                autocomplete="username"
                                required>

                        </div>

                    </div>

                    <div class="mb-4 row align-items-center g-1">

                        <label
                            for="password"
                            class="col-sm-3 col-form-label text-end pe-2 fw-normal text-nowrap">
                            Contraseña:
                        </label>

                        <div class="col-sm-9 position-relative">

                            <input
                                type="password"
                                id="password"
                                name="contrasena"
                                class="form-control pe-2"
                                autocomplete="current-password"
                                oninput="toggleIconVisibility()"
                                required>

                            <span
                                id="toggleIcon"
                                class="toggle-password"
                                onclick="togglePassword()">

                                <i id="icono" class="bi bi-eye"></i>

                            </span>

                        </div>

                    </div>

                    <div class="text-center">

                        <button
                            type="submit"
                            class="btn-login px-4">
                            Login
                        </button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <script src="assets/js/script.js"></script>

</body>

</html>