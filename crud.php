<?php

// conexion
include "db.php";

class Crud extends conexion {

    // metodo que guarda y recibe parametros para insertar en la bd
    public function guardar($nombreC, $personaV, $fecha, $horaEntrada, $horaSalida){
        $conexion = parent::conectar();
        // la hora de salida se trabaja para que sea nula cuando se agrega
        $horaSalidaSQL = empty($horaSalida) 
            ? "NULL" 
            : "'$horaSalida'";

        // se insertan los datos en la bd
        $sql = "INSERT INTO visitas (nombre_completo, persona_visitada, fecha, hora_entrada, hora_salida) 
                VALUES (
                    '$nombreC',
                    '$personaV',
                    '$fecha',
                    '$horaEntrada',
                    $horaSalidaSQL
                )";

        return mysqli_query($conexion, $sql);
}

    // metodo que muestra los datos de la tabla visitas por una consulta
    public function mostrar(){
            $conexion = parent::conectar(); //:: es metodo estatico, no es una instancia 
            $sql = "SELECT * FROM visitas";
            $respuesta = mysqli_query($conexion, $sql);
            return mysqli_fetch_all(
                $respuesta,
                MYSQLI_ASSOC
            );
    }

    // metodo para eliminar por medio de la id obtenida
    public function eliminar($id){
        $conexion = parent::conectar();
        $sql = "DELETE FROM visitas WHERE id = '$id'";
        return mysqli_query($conexion, $sql);
    }


    public function obtener($id){
        $conexion = parent::conectar();
        $sql = "SELECT * FROM visitas WHERE id = '$id'";
        $respuesta = mysqli_query($conexion, $sql);
        return mysqli_fetch_assoc($respuesta);
    }

    // metodo que edita la tabla con sus respectivos campos
    public function editar($id, $nombreC, $personaV, $fecha, $horaEntrada, $horaSalida){
        $conexion = parent::conectar();
        $consulta = "SELECT hora_salida FROM visitas WHERE id = '$id'";
        $resultado = mysqli_query($conexion, $consulta);
        $fila = mysqli_fetch_assoc($resultado);

        // esto esta para bloquear la hora de salida cuando esta ya se definio 
        // si esta null se cambia
        if(!is_null($fila['hora_salida'])){
            // ya tiene valor no se modifica
            $horaSalidaSQL = "'".$fila['hora_salida']."'";
        } else {
            // null se cambia
            $horaSalidaSQL = empty($horaSalida)
                ? "NULL"
                : "'$horaSalida'";
    }

    // ya con los cambios recibidos estos se agregan a la bd
    $sql = "UPDATE visitas SET 
                    nombre_completo = '$nombreC',
                    persona_visitada = '$personaV',
                    fecha = '$fecha',
                    hora_entrada = '$horaEntrada',
                    hora_salida = $horaSalidaSQL
            WHERE id = '$id'";

    return mysqli_query($conexion, $sql);
}
}
?>