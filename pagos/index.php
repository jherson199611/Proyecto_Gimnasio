<?php
require_once __DIR__ . '/../controladores/Controlador.php';

$controlador = new Controlador();
$datos = $controlador->pagos();
extract($datos);

require __DIR__ . '/../vistas/pagos.php';
