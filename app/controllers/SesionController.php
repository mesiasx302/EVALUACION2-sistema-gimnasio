<?php
declare(strict_types=1);

class SesionController
{
    public function __construct(private Sesion $model, private Miembro $miembros, private Entrenador $entrenadores) {}

    public function index(): void
    {
        $registros = $this->model->todos();
        $titulo = 'Sesiones de entrenamiento';
        require APP_PATH . '/views/sesiones/index.php';
    }

    private function catalogos(): array
    {
        return ['miembros' => $this->miembros->todos(), 'entrenadores' => $this->entrenadores->todos()];
    }

    public function crear(): void
    {
        $catalogos = $this->catalogos();
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            validar_csrf();
            $d = [
                'miembro_id' => (int)($_POST['miembro_id'] ?? 0),
                'entrenador_id' => (int)($_POST['entrenador_id'] ?? 0),
                'fecha_sesion' => str_replace('T', ' ', $_POST['fecha_sesion'] ?? ''),
                'descripcion' => trim($_POST['descripcion'] ?? ''),
            ];
            if (!$d['miembro_id'] || !$d['entrenador_id'] || $d['fecha_sesion'] === '') {
                flash('error', 'Selecciona un miembro, un entrenador y una fecha.');
            } else {
                $this->model->crear($d);
                flash('ok', 'Sesión registrada correctamente.');
                redirect('sesiones');
            }
        }
        $titulo = 'Registrar sesión';
        $registro = null;
        require APP_PATH . '/views/sesiones/formulario.php';
    }

    public function editar(): void
    {
        $id = (int)($_GET['id'] ?? 0);
        $registro = $this->model->buscar($id);
        if (!$registro) { http_response_code(404); exit('Sesión no encontrada'); }
        $catalogos = $this->catalogos();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            validar_csrf();
            $d = [
                'miembro_id' => (int)($_POST['miembro_id'] ?? 0),
                'entrenador_id' => (int)($_POST['entrenador_id'] ?? 0),
                'fecha_sesion' => str_replace('T', ' ', $_POST['fecha_sesion'] ?? ''),
                'descripcion' => trim($_POST['descripcion'] ?? ''),
            ];
            if (!$d['miembro_id'] || !$d['entrenador_id'] || $d['fecha_sesion'] === '') {
                flash('error', 'Selecciona un miembro, un entrenador y una fecha.');
            } else {
                $this->model->actualizar($id, $d);
                flash('ok', 'Sesión actualizada correctamente.');
                redirect('sesiones');
            }
        }
        $titulo = 'Editar sesión';
        require APP_PATH . '/views/sesiones/formulario.php';
    }

    public function eliminar(): void
    {
        validar_csrf();
        $this->model->eliminar((int)($_POST['id'] ?? 0));
        flash('ok', 'Sesión eliminada.');
        redirect('sesiones');
    }
}
