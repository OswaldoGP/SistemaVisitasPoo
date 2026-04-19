<?php
// se obtiene la id para editar 
include "crud.php";
$crud = new Crud();
$id = $_GET['id'];
$datos = $crud->obtener($id);
?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>crear una visita </title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container mt-5">

<h3>visita nueva</h3>
<hr>

<!-- el formulario para editar los campos -->
<form action="update.php" method="POST">

    <input type="hidden" name="id" value="<?php echo $datos['id']; ?>">

    <label>nombre completo</label>
    <input type="text" name="nombre_completo" class="form-control mb-3"
        value="<?php echo $datos['nombre_completo']; ?>" required>

    <label>persona visitada</label>
    <input type="text" name="persona_visitada" class="form-control mb-3"
        value="<?php echo $datos['persona_visitada']; ?>" required>

    <label>fecha</label>
    <input type="date" name="fecha" class="form-control mb-3"
        value="<?php echo $datos['fecha']; ?>" required>

    <label>hora entrada</label>
    <input type="time" name="hora_entrada" class="form-control mb-3"
        value="<?php echo $datos['hora_entrada']; ?>" required>

    <label>hora salida</label>
    <input type="time" name="hora_salida" class="form-control mb-3"
        value="<?php echo $datos['hora_salida']; ?>"
        <?php echo !is_null($datos['hora_salida']) ? "readonly" : ""; ?>>

    <button class="btn btn-primary">Actualizar</button>

</form>
</body>
</html>