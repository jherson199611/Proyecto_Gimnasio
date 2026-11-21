
<?php

require_once "../conexion/conn.php";

class Rutina
{
    public function registrar($nombre, $nivel, $descripcion)
    {
        $connect = Conexion::getInstancia()->getPDO();

        $sql = "INSERT INTO rutinas (nombre, nivel, descripcion)
                VALUES (:nombre, :nivel, :descripcion)";

        $stmt = $connect->prepare($sql);

        $stmt->bindValue(":nombre", $nombre, PDO::PARAM_STR);
        $stmt->bindValue(":nivel", $nivel, PDO::PARAM_STR);
        $stmt->bindValue(":descripcion", $descripcion, PDO::PARAM_STR);

        $stmt->execute();

        $filas = $stmt->rowCount();

        Conexion::getInstancia()->cerrarConexion();

        return $filas;
    }

    public function actualizar($id, $nombre, $nivel, $descripcion)
    {
        $connect = Conexion::getInstancia()->getPDO();

        $sql = "UPDATE rutinas
                SET nombre = :nombre, nivel = :nivel, descripcion = :descripcion
                WHERE id = :id";

        $stmt = $connect->prepare($sql);

        $stmt->bindValue(":id", $id, PDO::PARAM_INT);
        $stmt->bindValue(":nombre", $nombre, PDO::PARAM_STR);
        $stmt->bindValue(":nivel", $nivel, PDO::PARAM_STR);
        $stmt->bindValue(":descripcion", $descripcion, PDO::PARAM_STR);

        $stmt->execute();

        $filas = $stmt->rowCount();

        Conexion::getInstancia()->cerrarConexion();

        return $filas;
    }

    public function consultar()
    {
        $connect = Conexion::getInstancia()->getPDO();

        $sql = "SELECT * FROM rutinas";

        $stmt = $connect->prepare($sql);

        $stmt->execute();

        $rutinas = $stmt->fetchAll(PDO::FETCH_ASSOC);

        return $rutinas;
    }
}
?>
