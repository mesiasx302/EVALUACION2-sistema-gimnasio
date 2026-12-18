<?php
declare(strict_types=1);

$routes = [
    '/' => [
        'controller' => 'MiembroController',
        'action' => 'index',
    ],

    '/miembros' => [
        'controller' => 'MiembroController',
        'action' => 'index',
    ],

    '/miembros/crear' => [
        'controller' => 'MiembroController',
        'action' => 'crear',
    ],

    '/entrenadores' => [
        'controller' => 'EntrenadorController',
        'action' => 'index',
    ],

    '/entrenadores/crear' => [
        'controller' => 'EntrenadorController',
        'action' => 'crear',
    ],

    '/sesiones' => [
        'controller' => 'SesionController',
        'action' => 'index',
    ],

    '/sesiones/crear' => [
        'controller' => 'SesionController',
        'action' => 'crear',
    ],
];

