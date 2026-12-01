<?php
require_once __DIR__ . '/../controladores/Controlador.php';

$controlador = new Controlador();
$datos = $controlador->seguimiento();
extract($datos);

require __DIR__ . '/../vistas/seguimiento.php';
