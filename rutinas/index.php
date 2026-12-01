<?php
require_once __DIR__ . '/../controladores/Controlador.php';

$controlador = new Controlador();
$datos = $controlador->rutinas();
extract($datos);

require __DIR__ . '/../vistas/rutinas.php';
