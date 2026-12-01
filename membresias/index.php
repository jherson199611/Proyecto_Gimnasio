<?php
require_once __DIR__ . '/../controladores/Controlador.php';

$controlador = new Controlador();
$datos = $controlador->membresias();
extract($datos);

require __DIR__ . '/../vistas/membresias.php';
