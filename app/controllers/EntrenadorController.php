<?php
declare(strict_types=1);

class EntrenadorController
{
    public function __construct(private Entrenador $model) {}

    public function index(): void
    {
        $registros = $this->model->todos();
        $titulo = 'Entrenadores';
        require APP_PATH . '/views/entrenadores/index.php';
    }

    public function crear(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            validar_csrf();
            $d = [
                'nombre' => trim($_POST['nombre'] ?? ''),
                'especialidad' => trim($_POST['especialidad'] ?? ''),
                'telefono' => trim($_POST['telefono'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
            ];
            if ($d['nombre'] === '') {
                flash('error', 'El nombre es obligatorio.');
            } elseif ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
                flash('error', 'El correo electrónico no es válido.');
            } else {
                $this->model->crear($d);
                flash('ok', 'Entrenador registrado correctamente.');
                redirect('entrenadores');
            }
        }
        $titulo = 'Registrar entrenador';
        $registro = null;
        require APP_PATH . '/views/entrenadores/formulario.php';
    }

    public function editar(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $registro = $this->model->buscar($id);
        if (!$registro) { http_response_code(404); exit('Entrenador no encontrado'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            validar_csrf();
            $d = [
                'nombre' => trim($_POST['nombre'] ?? ''),
                'especialidad' => trim($_POST['especialidad'] ?? ''),
                'telefono' => trim($_POST['telefono'] ?? ''),
                'email' => trim($_POST['email'] ?? ''),
            ];
            if ($d['nombre'] === '') {
                flash('error', 'El nombre es obligatorio.');
            } elseif ($d['email'] !== '' && !filter_var($d['email'], FILTER_VALIDATE_EMAIL)) {
                flash('error', 'El correo electrónico no es válido.');
            } else {
                $this->model->actualizar($id, $d);
                flash('ok', 'Entrenador actualizado correctamente.');
                redirect('entrenadores');
            }
        }
        $titulo = 'Editar entrenador';
        require APP_PATH . '/views/entrenadores/formulario.php';
    }

    public function eliminar(): void
    {
        validar_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($this->model->tieneSesiones($id)) {
            flash('error', 'No se puede eliminar: el entrenador tiene sesiones asignadas.');
        } else {
            $this->model->eliminar($id);
            flash('ok', 'Entrenador eliminado.');
        }
        redirect('entrenadores');
    }
}
