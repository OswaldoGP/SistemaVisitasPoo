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

<!-- formulario para crear un registro -->
<form action="store.php" method="POST">
    <label for="nombre_completo">nombre completo</label>
    <input type="text" name="nombre_completo"  id="nombre_completo" class="form-control mb-3" placeholder="juan perez" required>

    <label for="persona_visitada">persona a la que visita</label>
    <input type="text" name="persona_visitada" id="persona_visitada"  class="form-control mb-3" placeholder="ing. popote" required>

    <label for="fecha">fecha de visita</label>
    <input type="date" name="fecha"  id="fecha" class="form-control mb-3" required>

    <label for="hora_entrada">hora de su entrada </label>
    <input type="time" name="hora_entrada"  id="hora_entrada" class="form-control mb-3" required>

    <!-- este se oculta ya que solo se puede mover cuando este se edita -->
    <input type="time" name="hora_salida" id="hora_salida" class="form-control mb-3"  hidden>

    <button class="btn btn-primary">Guardar</button>
    <a href="index.php" class="btn btn-secondary">Volver</a>

</form>

</body>
</html>