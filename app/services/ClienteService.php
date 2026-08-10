<?php

require_once __DIR__ . '/../models/ClienteModel.php';

class ClienteService
{

    private $model;

    public function __construct($conexion)
    {

        $this->model = new ClienteModel($conexion);
    }

    public function listarClientes()
    {

        return $this->model->obtenerTodos();
    }

    public function buscarClientes($texto)
    {

        return $this->model->buscar($texto);
    }

    public function obtenerCliente($id)
    {

        return $this->model->obtenerPorId($id);
    }

    public function obtenerGrupos()
    {

        return $this->model->obtenerGrupos();
    }

    public function obtenerGrupoPorClave($cveGrupo)
    {

        return $this->model->obtenerGrupoPorClave($cveGrupo);
    }

    public function crearCliente($data, $files = [])
    {

        $error = $this->validarDatos($data);

        if ($error) {

            return [
                'success' => false,
                'message' => $error
            ];
        }

        $grupo = $this->model->obtenerGrupoPorClave(
            $data['cve_grupo']
        );

        if (!$grupo) {

            return [
                'success' => false,
                'message' => 'No existe un grupo con esa clave.'
            ];
        }

        $data['id_grupo'] = $grupo['id'];

        $foto = $this->procesarFoto($files);

        if (isset($foto['error'])) {

            return [
                'success' => false,
                'message' => $foto['error']
            ];
        }

        $ineFrente = $this->procesarDocumento($files, 'ine_frente');

        if (isset($ineFrente['error'])) {

            return [
                'success' => false,
                'message' => $ineFrente['error']
            ];
        }

        $ineReverso = $this->procesarDocumento($files, 'ine_reverso');

        if (isset($ineReverso['error'])) {

            return [
                'success' => false,
                'message' => $ineReverso['error']
            ];
        }

        $comprobanteDomicilio = $this->procesarDocumento(
            $files,
            'comprobante_domicilio'
        );

        if (isset($comprobanteDomicilio['error'])) {

            return [
                'success' => false,
                'message' => $comprobanteDomicilio['error']
            ];
        }

        $data['foto'] = $foto;
        $data['ine_frente'] = $ineFrente;
        $data['ine_reverso'] = $ineReverso;
        $data['comprobante_domicilio'] = $comprobanteDomicilio;

        if ($this->model->crear($data)) {

            return [
                'success' => true,
                'message' => ''
            ];
        }

        return [
            'success' => false,
            'message' => 'Error al guardar el cliente.'
        ];
    }

    public function actualizarCliente($id, $data, $files = [])
    {

        $error = $this->validarDatos($data);

        if ($error) {

            return [
                'success' => false,
                'message' => $error
            ];
        }

        $cliente = $this->model->obtenerPorId($id);

        if (!$cliente) {

            return [
                'success' => false,
                'message' => 'Cliente no encontrado.'
            ];
        }

        $foto = $cliente['foto'];
        $ineFrente = $cliente['ine_frente'];
        $ineReverso = $cliente['ine_reverso'];
        $comprobanteDomicilio = $cliente['comprobante_domicilio'];

        $nuevaFoto = $this->procesarFoto($files);

        if (isset($nuevaFoto['error'])) {

            return [
                'success' => false,
                'message' => $nuevaFoto['error']
            ];
        }

        if ($nuevaFoto !== null) {

            $foto = $nuevaFoto;
        }

        $nuevoIneFrente = $this->procesarDocumento($files, 'ine_frente');

        if (isset($nuevoIneFrente['error'])) {

            return [
                'success' => false,
                'message' => $nuevoIneFrente['error']
            ];
        }

        if ($nuevoIneFrente !== null) {
            $ineFrente = $nuevoIneFrente;
        }

        $nuevoIneReverso = $this->procesarDocumento($files, 'ine_reverso');

        if (isset($nuevoIneReverso['error'])) {

            return [
                'success' => false,
                'message' => $nuevoIneReverso['error']
            ];
        }

        if ($nuevoIneReverso !== null) {
            $ineReverso = $nuevoIneReverso;
        }

        $nuevoComprobanteDomicilio = $this->procesarDocumento(
            $files,
            'comprobante_domicilio'
        );

        if (isset($nuevoComprobanteDomicilio['error'])) {

            return [
                'success' => false,
                'message' => $nuevoComprobanteDomicilio['error']
            ];
        }

        if ($nuevoComprobanteDomicilio !== null) {
            $comprobanteDomicilio = $nuevoComprobanteDomicilio;
        }

        $data['foto'] = $foto;
        $data['ine_frente'] = $ineFrente;
        $data['ine_reverso'] = $ineReverso;
        $data['comprobante_domicilio'] = $comprobanteDomicilio;

        if ($this->model->actualizar($id, $data)) {
            foreach ([[$cliente['foto'], $foto], [$cliente['ine_frente'], $ineFrente], [$cliente['ine_reverso'], $ineReverso], [$cliente['comprobante_domicilio'], $comprobanteDomicilio]] as $pair) {
                [$oldPath, $newPath] = $pair;
                if ($oldPath && $newPath && $oldPath !== $newPath) $this->eliminarArchivoPublico($oldPath);
            }
            return ['success' => true, 'message' => ''];
        }

        return [
            'success' => false,
            'message' => 'Error al actualizar el cliente.'
        ];
    }

    public function eliminarCliente($id)
    {

        if ($this->model->tienePrestamos($id)) {

            return [
                'success' => false,
                'message' => 'El cliente tiene préstamos registrados.'
            ];
        }

        if ($this->model->eliminar($id)) {

            return [
                'success' => true,
                'message' => ''
            ];
        }

        return [
            'success' => false,
            'message' => 'Error al eliminar el cliente.'
        ];
    }

    private function validarDatos($data)
    {

        $regexNombre = '/^[a-zA-ZáéíóúÁÉÍÓÚñÑ\s]+$/';

        if (
            !preg_match($regexNombre, trim($data['nombre'] ?? '')) ||
            !preg_match($regexNombre, trim($data['paterno'] ?? '')) ||
            !preg_match($regexNombre, trim($data['materno'] ?? ''))
        ) {

            return 'Los nombres solo pueden contener letras.';
        }

        if (
            !preg_match(
                '/^[0-9]{10}$/',
                trim($data['telefono'] ?? '')
            )
        ) {

            return 'El teléfono debe tener 10 dígitos.';
        }

        if (
            !in_array(
                $data['genero'] ?? '',
                ['masculino', 'femenino', 'otro']
            )
        ) {

            return 'Selecciona un género válido.';
        }

        return null;
    }

    private function procesarDocumento($files, $campo)
    {

        if (
            !isset($files[$campo]) ||
            $files[$campo]['error'] != 0
        ) {
            return null;
        }

        if ($campo === 'comprobante_domicilio') {
            $carpeta = __DIR__ . '/../../public/uploads/comprobantes_domicilio';
            $rutaPublica = 'uploads/comprobantes_domicilio/';
            $tipoDocumento = 'comprobante de domicilio';
        } else {
            $carpeta = __DIR__ . '/../../public/uploads/ine';
            $rutaPublica = 'uploads/ine/';
            $tipoDocumento = 'la INE';
        }

        if (!is_dir($carpeta)) {
            mkdir($carpeta, 0755, true);
        }

        if (($files[$campo]['size'] ?? 0) > 8 * 1024 * 1024) return ['error' => 'El archivo no puede superar 8 MB.'];
        if (!is_uploaded_file($files[$campo]['tmp_name'])) return ['error' => 'El archivo recibido no es válido.'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($files[$campo]['tmp_name']);
        $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp', 'application/pdf' => 'pdf'];
        if (!isset($permitidos[$mime])) {

            return [
                'error' =>
                "Solo se permiten archivos JPG, PNG, WEBP o PDF para {$tipoDocumento}."
            ];
        }

        $extension = $permitidos[$mime];
        $nombreArchivo = bin2hex(random_bytes(16)) . '.' . $extension;

        $rutaFisica =
            $carpeta . '/' . $nombreArchivo;

        if (
            !move_uploaded_file(
                $files[$campo]['tmp_name'],
                $rutaFisica
            )
        ) {

            return [
                'error' =>
                "No fue posible guardar el archivo de {$tipoDocumento}."
            ];
        }

        return $rutaPublica . $nombreArchivo;
    }

    private function procesarFoto($files)
    {

        if (
            !isset($files['foto']) ||
            $files['foto']['error'] != 0
        ) {

            return null;
        }

        $carpeta = __DIR__ . '/../../public/uploads/clientes';

        if (!is_dir($carpeta)) {

            mkdir($carpeta, 0755, true);
        }

        if (($files['foto']['size'] ?? 0) > 5 * 1024 * 1024) return ['error' => 'La imagen no puede superar 5 MB.'];
        if (!is_uploaded_file($files['foto']['tmp_name'])) return ['error' => 'La imagen recibida no es válida.'];
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($files['foto']['tmp_name']);
        $permitidos = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($permitidos[$mime])) {

            return [
                'error' =>
                'Solo se permiten imágenes JPG, PNG o WEBP.'
            ];
        }

        $extension = $permitidos[$mime];
        $nombreArchivo = bin2hex(random_bytes(16)) . '.' . $extension;

        $rutaFisica =
            $carpeta . '/' . $nombreArchivo;

        if (
            !move_uploaded_file(
                $files['foto']['tmp_name'],
                $rutaFisica
            )
        ) {

            return [
                'error' =>
                'No fue posible guardar la imagen.'
            ];
        }

        return 'uploads/clientes/' . $nombreArchivo;
    }
    private function eliminarArchivoPublico(?string $ruta): void
    {
        if (!$ruta || str_contains($ruta, '..')) return;
        $base = realpath(__DIR__ . '/../../public');
        $archivo = realpath(__DIR__ . '/../../public/' . ltrim($ruta, '/'));
        if ($base && $archivo && str_starts_with($archivo, $base . DIRECTORY_SEPARATOR) && is_file($archivo)) @unlink($archivo);
    }
}
