<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../config/Conexion.php';
function db() {
    static $conexion = null;
    if ($conexion === null) $conexion = (new Conexion())->conectar();
    return $conexion;
}
function h($valor) { return htmlspecialchars((string)($valor ?? ''), ENT_QUOTES, 'UTF-8'); }
function requiereAdmin() {
    if (empty($_SESSION['usuario'])) {
        header('Location: ../login.php');
        exit;
    }
    $rol = strtolower(trim($_SESSION['usuario']['rol'] ?? ''));
    if ($rol !== 'administrador') {
        http_response_code(403);
        exit('Acceso denegado.');
    }
}
function encabezado($titulo) {
    echo '<!DOCTYPE html><html lang="es"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><title>'.h($titulo).'</title><link rel="stylesheet" href="../assets/estilos.css"></head><body>';
    echo '<header class="barra-superior"><a class="marca" href="../index.php">Sistema de Gimnasio</a><nav class="nav-superior"><a href="../index.php">Inicio</a><a href="../logout.php">Cerrar sesión</a></nav></header>';
    echo '<main class="contenedor"><h1>'.h($titulo).'</h1>';
}
function pie() { echo '</main></body></html>'; }
