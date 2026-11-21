
<?php

require_once "../modelos/Rutina.php";

class RutinaController
{
    public function registrar($nombre, $nivel, $descripcion)
    {
        $rutina = new Rutina();
        return $rutina->registrar($nombre, $nivel, $descripcion);
    }

    public function actualizar($id, $nombre, $nivel, $descripcion)
    {
        $rutina = new Rutina();
        return $rutina->actualizar($id, $nombre, $nivel, $descripcion);
    }

    public function consultar()
    {
        $rutina = new Rutina();
        return $rutina->consultar();
    }
}
?>