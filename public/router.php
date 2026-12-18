<?php
$archivo = __DIR__ . parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
if (PHP_SAPI === 'cli-server' && is_file($archivo)) {
    return false;
}
require __DIR__ . '/index.php';
