<?php
require_once __DIR__ . '/controladores/Controlador.php';

$controlador = new Controlador();
$datos = $controlador->panel();
extract($datos);

require __DIR__ . '/vistas/panel.php';
