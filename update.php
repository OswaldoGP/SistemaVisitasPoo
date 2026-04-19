<?php

include "crud.php";

// se obtienen los datos para mandarlos al metodo editar del crud y poder actualizar
$id = $_POST['id']; 
$nombreC = $_POST['nombre_completo'];
$personaV = $_POST['persona_visitada'];
$fecha = $_POST['fecha'];
$horaEntrada = $_POST['hora_entrada'];
$horaSalida = $_POST['hora_salida'];

$crud = new Crud();

if($crud->editar($id, $nombreC, $personaV, $fecha, $horaEntrada, $horaSalida)){
    header("Location:index.php");
} else {
    echo "Error al actualizar";
}