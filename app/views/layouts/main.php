<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="csrf-token" content="<?= htmlspecialchars($_SESSION['csrf_token'] ?? '', ENT_QUOTES) ?>">
    <title>Portal de Préstamos Académicos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="icon" type="image/png" href="assets/img/icon.png">
    <link rel="stylesheet" href="assets/css/inicio.css">
</head>

<body>

    <div class="main-container">

        <div class="top-header d-flex justify-content-between align-items-center">
            <div>
                <a href="index.php?controller=home&action=index">
                    <img src="assets/img/logo.png" alt="Logo" style="height:70px;">
                </a>
            </div>
            <div class="top-title">
                <a href="index.php?controller=home&action=index" class="title-link">
                    PORTAL DE PRÉSTAMOS ACADÉMICOS
                </a>
            </div>
        </div>

        <div class="blue-bar d-flex justify-content-end gap-2 pe-4">
            <div>
                <a href="index.php?controller=home&action=index" class="btn-green-inicio-salir">INICIO</a>
            </div>
            <div>
                <a href="index.php?controller=usuario&action=edit&id=<?= $_SESSION['id'] ?>" class="btn-green-inicio-salir">
                    PERFIL
                </a>
            </div>
            <div>
                <a href="index.php?controller=auth&action=logout" class="btn-green-inicio-salir">
                    SALIR
                </a>
            </div>
        </div>

        <div class="row g-0">

            <div class="col-md-2 sidebar">
                <a href="index.php?controller=usuario&action=index">
                    Gestión de Usuarios
                </a>

                <div class="menu-item">
                    <a href="#" class="menu-toggle" onclick="toggleSubmenu(event)">
                        Gestión de Altas
                        <span class="menu-toggle-icon"><?= !empty($submenu_altas_open) ? '-' : '+'; ?></span>
                    </a>

                    <div class="submenu" <?php if (!empty($submenu_altas_open)) echo 'style="display:block;"'; ?>>
                        <a href="index.php?controller=grupo&action=crear">Alta de Grupos</a>
                        <a href="index.php?controller=cliente&action=crear">Alta de Clientes</a>
                    </div>
                </div>

                <div class="menu-item menu-catalogos">
                    <a href="#" class="menu-toggle" onclick="toggleSubmenu(event)">
                        Catálogos
                        <span class="menu-toggle-icon"><?= !empty($submenu_catalogos_open) ? '-' : '+'; ?></span>
                    </a>

                    <div class="submenu" <?php if (!empty($submenu_catalogos_open)) echo 'style="display:block;"'; ?>>
                        <a href="index.php?controller=grupo&action=index">Lista de Grupos</a>
                        <a href="index.php?controller=cliente&action=index">Lista de Clientes</a>
                    </div>
                </div>

                <a href="index.php?controller=prestamo&action=index">Gestión de Préstamos</a>
                <a href="index.php?controller=nota&action=index">Notas</a>

                <div class="menu-item menu-configuracion">
                    <a href="#" class="menu-toggle" onclick="toggleSubmenu(event)">
                        Configuración
                        <span class="menu-toggle-icon"><?= !empty($submenu_configuracion_open) ? '-' : '+'; ?></span>
                    </a>

                    <div class="submenu" <?php if (!empty($submenu_configuracion_open)) echo 'style="display:block;"'; ?>>
                        <a href="index.php?controller=configuracion&action=capitalInicial">
                            Capital Inicial
                        </a>

                        <a href="index.php?controller=configuracion&action=intereses">
                            Intereses
                        </a>

                        <a href="index.php?controller=configuracion&action=modalidades">
                            Modalidades de Pago
                        </a>

                        <a href="index.php?controller=configuracion&action=penalizacion">
                            Penalización por Mora
                        </a>

                    </div>
                </div>
            </div>

            <div class="col-md-10 content">

                <?php echo $content; ?>

            </div>

        </div>
    </div>
    </div>

    <script src="assets/js/script.js"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const token = document.querySelector('meta[name="csrf-token"]')?.content;
            document.querySelectorAll('form[method="POST"], form[method="post"]').forEach(function(form) {
                if (!form.querySelector('input[name="csrf_token"]') && token) {
                    const input = document.createElement("input");
                    input.type = "hidden";
                    input.name = "csrf_token";
                    input.value = token;
                    form.appendChild(input);
                }
            });
        });
    </script>

</body>

</html>