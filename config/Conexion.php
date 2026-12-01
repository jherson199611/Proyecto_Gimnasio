<?php
class Conexion {
    private $host = 'localhost';
    private $bd = 'gimnasio_db';
    private $usuario = 'root';
    private $clave = 'jherson';

    public function conectar() {
        try {
            return new PDO(
                "mysql:host={$this->host};dbname={$this->bd};charset=utf8mb4",
                $this->usuario,
                $this->clave,
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false
                ]
            );
        } catch (PDOException $e) {
            die("No se pudo conectar con la base de datos. Verifique config/Conexion.php y que MySQL esté iniciado.");
        }
    }
}
