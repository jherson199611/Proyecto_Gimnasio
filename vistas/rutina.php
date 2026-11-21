
<?php

require_once "../controladores/rutinaController.php";

$rutinaController = new RutinaController();

if (isset($_POST["registrar"])) {

    $nombre = $_POST["nombre"];
    $nivel = $_POST["nivel"];
    $descripcion = $_POST["descripcion"];

    $resultado = $rutinaController->registrar($nombre, $nivel, $descripcion);

    if ($resultado > 0) {
        echo "Rutina registrada correctamente";
    } else {
        echo "No se pudo registrar la rutina";
    }
}

if (isset($_POST["actualizar"])) {

    $id = $_POST["id"];
    $nombre = $_POST["nombre"];
    $nivel = $_POST["nivel"];
    $descripcion = $_POST["descripcion"];

    $resultado = $rutinaController->actualizar($id, $nombre, $nivel, $descripcion);

    if ($resultado > 0) {
        echo "Rutina actualizada correctamente";
    } else {
        echo "No se pudo actualizar la rutina";
    }
}

$rutinas = $rutinaController->consultar();

?>

<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <title>Gestión de Rutinas</title>
</head>

<body>
    <h2>Registrar Rutina</h2>

    <form action="" method="POST">

        <label>Nombre de la Rutina</label>
        <input type="text" name="nombre" required>
        <br><br>
        <label>Nivel</label>
        <select name="nivel" required>
            <option value="">Seleccionar nivel</option>
            <option value="Básico">Básico</option>
            <option value="Intermedio">Intermedio</option>
            <option value="Avanzado">Avanzado</option>
        </select>
        <br><br>
        <label>Descripción</label>
        <textarea name="descripcion"></textarea>
        <br><br>
        <button type="submit" name="registrar">
            Registrar Rutina
        </button>
    </form>
    <hr>
    <h3>Consultar Rutinas</h3>
    <table border="1">

        <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Nivel</th>
            <th>Descripción</th>
            <th>Acción</th>
        </tr>
        <?php foreach ($rutinas as $rutina) { ?>

                <tr>
                <td><?php echo $rutina["id"]; ?></td>
                <td><?php echo $rutina["nombre"]; ?></td>
                <td><?php echo $rutina["nivel"]; ?></td>
                <td><?php echo $rutina["descripcion"]; ?></td>
                <td>
                    <form action="" method="POST">
                        <input type="hidden" name="id"
                            value="<?php echo $rutina["id"]; ?>">
                        <input type="text" name="nombre"
                            value="<?php echo $rutina["nombre"]; ?>" required>
                        <select name="nivel" required>
                            <option value="Básico"
                                <?php if ($rutina["nivel"] == "Básico") echo "selected"; ?>>
                                Básico
                            </option>
                            <option value="Intermedio"
                                <?php if ($rutina["nivel"] == "Intermedio") echo "selected"; ?>>
                                Intermedio
                            </option>
                            <option value="Avanzado"
                                <?php if ($rutina["nivel"] == "Avanzado") echo "selected"; ?>>
                                Avanzado
                            </option>
                        </select>
                        <input type="text" name="descripcion"
                            value="<?php echo $rutina["descripcion"]; ?>">
                        <button type="submit" name="actualizar">
                            Actualizar
                        </button>
                    </form>
                </td>
            </tr>
        <?php } ?>
    </table>
</body>

</html>
