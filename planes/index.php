<?php
require_once __DIR__ . '/../controladores/Controlador.php';

$controlador = new Controlador();
$datos = $controlador->planes();
extract($datos);

require __DIR__ . '/../vistas/planes.php';
