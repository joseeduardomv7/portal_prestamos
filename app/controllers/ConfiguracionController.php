<?php

require_once __DIR__ . '/BaseController.php';
require_once __DIR__ . '/../services/ConfiguracionService.php';

class ConfiguracionController extends BaseController
{
    private $service;

    private function redirigirAlListado(string $action, array $resultado): void
    {
        $mensaje = strip_tags($resultado['alerta'] ?? '');
        $this->redirect('index.php?controller=configuracion&action=' . $action . '&alerta=' . urlencode($mensaje));
    }

    private function esAlertaExitosa(string $alerta): bool
    {
        return strpos($alerta, 'alert-success') !== false;
    }

    public function __construct()
    {
        if (!isset($_SESSION['id']) || ($_SESSION['tipo'] ?? '') !== 'admin') {
            $this->redirect('index.php?controller=auth&action=formLogin');
        }

        global $conexion;
        $this->service = new ConfiguracionService($conexion);
    }

    public function intereses()
    {
        $data = $this->paginateResult($this->service->obtenerIntereses(), (int)($_GET['page'] ?? 1), 20);
        $this->view('configuracion/intereses', ['reglas' => $data['items'], 'pagination' => $data['pagination'], 'alerta' => !empty($_GET['alerta']) ? "<div class='alert alert-success'>" . htmlspecialchars($_GET['alerta'], ENT_QUOTES) . "</div>" : '']);
    }

    public function crearInteres()
    {
        $alerta = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = $this->service->crearReglaInteres($_POST);
            $alerta = $resultado['alerta'];

            if ($this->esAlertaExitosa($alerta)) {
                $this->redirigirAlListado('intereses', $resultado);
                return;
            }
        }

        $this->view('configuracion/intereses_crear', [
            'alerta' => $alerta
        ]);
    }

    public function editarInteres()
    {
        $id = (int)($_GET['id'] ?? 0);
        $alerta = '';
        $regla = $this->service->obtenerInteres($id);
        if (!$regla) {
            $this->redirect('index.php?controller=configuracion&action=intereses');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = $this->service->editarReglaInteres($id, $_POST);
            $alerta = $resultado['alerta'];
            $regla = array_merge($regla, $_POST);

            if ($this->esAlertaExitosa($alerta)) {
                $this->redirigirAlListado('intereses', $resultado);
                return;
            }
        }
        $this->view('configuracion/intereses_editar', ['alerta' => $alerta, 'regla' => $regla]);
    }

    public function toggleInteres()
    {
        $resultado = $this->service->toggleInteres((int)($_GET['id'] ?? 0));
        $this->redirect('index.php?controller=configuracion&action=intereses&alerta=' . urlencode(strip_tags($resultado['alerta'])));
    }

    public function modalidades()
    {
        $data = $this->paginateResult($this->service->obtenerModalidades(), (int)($_GET['page'] ?? 1), 20);
        $this->view('configuracion/modalidades', ['modalidades' => $data['items'], 'pagination' => $data['pagination'], 'alerta' => !empty($_GET['alerta']) ? "<div class='alert alert-success'>" . htmlspecialchars($_GET['alerta'], ENT_QUOTES) . "</div>" : '']);
    }

    public function crearModalidad()
    {
        $alerta = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = $this->service->crearModalidad($_POST);
            $alerta = $resultado['alerta'];

            if ($this->esAlertaExitosa($alerta)) {
                $this->redirigirAlListado('modalidades', $resultado);
                return;
            }
        }

        $this->view('configuracion/modalidades_crear', [
            'alerta' => $alerta
        ]);
    }

    public function editarModalidad()
    {
        $id = (int)($_GET['id'] ?? 0);
        $alerta = '';
        $modalidad = $this->service->obtenerModalidad($id);
        if (!$modalidad) {
            $this->redirect('index.php?controller=configuracion&action=modalidades');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = $this->service->editarModalidad($id, $_POST);
            $alerta = $resultado['alerta'];
            $modalidad = array_merge($modalidad, $_POST);

            if ($this->esAlertaExitosa($alerta)) {
                $this->redirigirAlListado('modalidades', $resultado);
                return;
            }
        }
        $this->view('configuracion/modalidades_editar', ['alerta' => $alerta, 'modalidad' => $modalidad]);
    }

    public function toggleModalidad()
    {
        $resultado = $this->service->toggleModalidad((int)($_GET['id'] ?? 0));
        $this->redirect('index.php?controller=configuracion&action=modalidades&alerta=' . urlencode(strip_tags($resultado['alerta'])));
    }

    public function penalizacion()
    {
        $data = $this->paginateResult($this->service->obtenerMoras(), (int)($_GET['page'] ?? 1), 20);
        $this->view('configuracion/penalizacion', ['reglas' => $data['items'], 'pagination' => $data['pagination'], 'alerta' => !empty($_GET['alerta']) ? "<div class='alert alert-success'>" . htmlspecialchars($_GET['alerta'], ENT_QUOTES) . "</div>" : '']);
    }

    public function editarPenalizacion()
    {
        $id = (int)($_GET['id'] ?? 0);
        $alerta = '';
        $regla = $this->service->obtenerMora($id);
        if (!$regla) {
            $this->redirect('index.php?controller=configuracion&action=penalizacion');
            return;
        }
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = $this->service->editarReglaMora($id, $_POST);
            $alerta = $resultado['alerta'];
            $regla = array_merge($regla, $_POST);

            if ($this->esAlertaExitosa($alerta)) {
                $this->redirigirAlListado('penalizacion', $resultado);
                return;
            }
        }
        $this->view('configuracion/penalizacion_editar', ['alerta' => $alerta, 'regla' => $regla]);
    }

    public function togglePenalizacion()
    {
        $resultado = $this->service->toggleMora((int)($_GET['id'] ?? 0));
        $this->redirect('index.php?controller=configuracion&action=penalizacion&alerta=' . urlencode(strip_tags($resultado['alerta'])));
    }

    public function crearPenalizacion()
    {
        $alerta = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = $this->service->crearReglaMora($_POST);
            $alerta = $resultado['alerta'];

            if ($this->esAlertaExitosa($alerta)) {
                $this->redirigirAlListado('penalizacion', $resultado);
                return;
            }
        }

        $this->view('configuracion/penalizacion_crear', [
            'alerta' => $alerta
        ]);
    }

    public function capitalInicial()
    {
        $alerta = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $resultado = $this->service->guardarCapitalInicial($_POST);
            $alerta = $resultado['alerta'];
        }

        $capital_inicial = $this->service->obtenerCapitalInicial();

        $this->view('configuracion/capital_inicial', [
            'alerta' => $alerta,
            'capital_inicial' => $capital_inicial
        ]);
    }
}
