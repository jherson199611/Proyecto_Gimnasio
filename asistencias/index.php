<?php
require_once __DIR__ . '/../controladores/Controlador.php';

$controlador = new Controlador();
$datos = $controlador->asistencias();
extract($datos);

require __DIR__ . '/../vistas/asistencias.php';
