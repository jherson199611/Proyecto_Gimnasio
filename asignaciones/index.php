<?php
require_once __DIR__ . '/../controladores/Controlador.php';

$controlador = new Controlador();
$datos = $controlador->asignaciones();
extract($datos);

require __DIR__ . '/../vistas/asignaciones.php';
