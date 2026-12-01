<?php
require_once __DIR__ . '/../controladores/Controlador.php';

$controlador = new Controlador();
$datos = $controlador->usuarios();
extract($datos);

require __DIR__ . '/../vistas/usuarios.php';
