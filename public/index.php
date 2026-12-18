<?php
declare(strict_types=1);

session_start();

define('ROOT_PATH', dirname(__DIR__));
define('APP_PATH', ROOT_PATH . '/app');

require APP_PATH . '/config/Database.php';
require APP_PATH . '/models/Miembro.php';
require APP_PATH . '/models/Entrenador.php';
require APP_PATH . '/models/Sesion.php';
require APP_PATH . '/controllers/MiembroController.php';
require APP_PATH . '/controllers/EntrenadorController.php';
require APP_PATH . '/controllers/SesionController.php';

function e(mixed $valor): string {
    return htmlspecialchars((string)$valor, ENT_QUOTES, 'UTF-8');
}
function redirect(string $ruta): never {
    header('Location: /' . $ruta);
    exit;
}
function flash(string $tipo, string $mensaje): void {
    $_SESSION['flash'] = ['tipo' => $tipo, 'mensaje' => $mensaje];
}
function obtener_flash(): ?array {
    $f = $_SESSION['flash'] ?? null;
    unset($_SESSION['flash']);
    return $f;
}
function csrf_token(): string {
    if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(32));
    return $_SESSION['csrf'];
}
function validar_csrf(): void {
    if (!hash_equals($_SESSION['csrf'] ?? '', $_POST['csrf'] ?? '')) {
        http_response_code(419);
        exit('Solicitud no válida. Recarga la página e inténtalo de nuevo.');
    }
}

try {
    $db = (new Config\Conexion())->getConnection();
} catch (RuntimeException $e) {
    http_response_code(500);
    exit(e($e->getMessage()));
}

$miembroModel = new Miembro($db);
$entrenadorModel = new Entrenador($db);
$sesionModel = new Sesion($db);

$miembros = new MiembroController($miembroModel);
$entrenadores = new EntrenadorController($entrenadorModel);
$sesiones = new SesionController($sesionModel, $miembroModel, $entrenadorModel);

$ruta = trim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/');
if ($ruta === '') $ruta = 'inicio';
$metodo = $_SERVER['REQUEST_METHOD'];

try {
    switch ($ruta) {
        case 'inicio':
            $titulo = 'Panel principal';
            require APP_PATH . '/views/inicio.php';
            break;
        case 'miembros': $miembros->index(); break;
        case 'miembros/crear': $miembros->crear(); break;
        case 'miembros/editar': $miembros->editar(); break;
        case 'miembros/eliminar':
            if ($metodo !== 'POST') { http_response_code(405); exit('Método no permitido'); }
            $miembros->eliminar(); break;
        case 'entrenadores': $entrenadores->index(); break;
        case 'entrenadores/crear': $entrenadores->crear(); break;
        case 'entrenadores/editar': $entrenadores->editar(); break;
        case 'entrenadores/eliminar':
            if ($metodo !== 'POST') { http_response_code(405); exit('Método no permitido'); }
            $entrenadores->eliminar(); break;
        case 'sesiones': $sesiones->index(); break;
        case 'sesiones/crear': $sesiones->crear(); break;
        case 'sesiones/editar': $sesiones->editar(); break;
        case 'sesiones/eliminar':
            if ($metodo !== 'POST') { http_response_code(405); exit('Método no permitido'); }
            $sesiones->eliminar(); break;
        default:
            http_response_code(404);
            $titulo = 'Página no encontrada';
            require APP_PATH . '/views/404.php';
    }
} catch (PDOException $e) {
    http_response_code(500);
    echo 'Ocurrió un error al procesar la operación. Verifica los datos y las relaciones.';
}
