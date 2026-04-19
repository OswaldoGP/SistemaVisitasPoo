<?php include "crud.php"; ?>

<!doctype html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <title>Visitas</title>
    <link rel="stylesheet" href="estilos.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.1/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="container mt-5">

<h3>Visitas</h3>
<a href="create.php" class="btn btn-success mb-3">+ Nueva visita</a>

<!-- tabla -->
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nombre</th>
            <th>Visita</th>
            <th>Fecha</th>
            <th>Entrada</th>
            <th>Salida</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>

    <tbody>
        <!-- instancia, y se recorre el arreglo-->
        <?php 
            $crud = new crud();
            $datos = $crud->mostrar();
            foreach($datos as $dato):
                $id = $dato['id'];
        ?>
        <tr>
                <!-- se muestra el contenido-->
            <td><?php echo $dato['nombre_completo']; ?></td>
            <td><?php echo $dato['persona_visitada']; ?></td>
            <td><?php echo $dato['fecha']; ?></td>
            <td><?php echo $dato['hora_entrada']; ?></td>

            <td>
                <?php echo is_null($dato['hora_salida']) ? "—" : $dato['hora_salida']; ?>
            </td>

            
            <td>
                <!-- si esta vacio la hora de salida es por que sigue adentro y si este salio estara en null-->
                <?php 
                    if(is_null($dato['hora_salida'])){
                        echo " 🟢 Dentro";
                    } else {
                        echo " 🔴 Fuera";
                    }
                ?>
            </td>

                <!-- boton para editar -->
            <td>
                <a href="edit.php?id=<?php echo $id; ?>" class="btn btn-warning btn-sm">
                    Editar
                </a>

                <!-- boton con confirmacion para eliminar -->
                <a href="delete.php?id=<?php echo $id; ?>" 
                   onclick="return confirm('¿Estás seguro de eliminar este registro?');"
                   class="btn btn-danger btn-sm">
                   Eliminar
                </a>
            </td>

        </tr>

        <?php endforeach; ?>
    </tbody>
</table>

</body>
</html>