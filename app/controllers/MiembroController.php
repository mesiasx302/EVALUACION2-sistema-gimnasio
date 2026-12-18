<?php
declare(strict_types=1);

class MiembroController
{
    public function __construct(private Miembro $model) {}

    public function index(): void
    {
        $registros = $this->model->todos();
        $titulo = 'Miembros';
        require APP_PATH . '/views/miembros/index.php';
    }

    public function crear(): void
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            validar_csrf();
            $d = [
                'nombre' => trim($_POST['nombre'] ?? ''),
                'apellido' => trim($_POST['apellido'] ?? ''),
                'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? '',
                'tipo_membresia' => trim($_POST['tipo_membresia'] ?? ''),
            ];
            if ($d['nombre'] === '' || $d['apellido'] === '' || $d['fecha_nacimiento'] === '' || $d['tipo_membresia'] === '') {
                flash('error', 'Completa todos los campos obligatorios.');
            } else {
                $this->model->crear($d);
                flash('ok', 'Miembro registrado correctamente.');
                redirect('miembros');
            }
        }
        $titulo = 'Registrar miembro';
        $registro = null;
        require APP_PATH . '/views/miembros/formulario.php';
    }

    public function editar(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $registro = $this->model->buscar($id);
        if (!$registro) { http_response_code(404); exit('Miembro no encontrado'); }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            validar_csrf();
            $d = [
                'nombre' => trim($_POST['nombre'] ?? ''),
                'apellido' => trim($_POST['apellido'] ?? ''),
                'fecha_nacimiento' => $_POST['fecha_nacimiento'] ?? '',
                'tipo_membresia' => trim($_POST['tipo_membresia'] ?? ''),
            ];
            if ($d['nombre'] === '' || $d['apellido'] === '' || $d['fecha_nacimiento'] === '' || $d['tipo_membresia'] === '') {
                flash('error', 'Completa todos los campos obligatorios.');
            } else {
                $this->model->actualizar($id, $d);
                flash('ok', 'Miembro actualizado correctamente.');
                redirect('miembros');
            }
        }
        $titulo = 'Editar miembro';
        require APP_PATH . '/views/miembros/formulario.php';
    }

    public function eliminar(): void
    {
        validar_csrf();
        $id = (int)($_POST['id'] ?? 0);
        if ($this->model->tieneSesiones($id)) {
            flash('error', 'No se puede eliminar: el miembro tiene sesiones registradas.');
        } else {
            $this->model->eliminar($id);
            flash('ok', 'Miembro eliminado.');
        }
        redirect('miembros');
    }
}
