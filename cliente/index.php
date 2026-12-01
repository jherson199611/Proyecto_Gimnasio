<?php
require_once __DIR__ . '/../controladores/Controlador.php';

$controlador = new Controlador();
$datos = $controlador->cliente();
extract($datos);

require __DIR__ . '/../vistas/cliente.php';
