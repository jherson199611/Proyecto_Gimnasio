<?php
require_once __DIR__ . '/controladores/Controlador.php';

$controlador = new Controlador();
$datos = $controlador->login();
extract($datos);

require __DIR__ . '/vistas/login.php';
