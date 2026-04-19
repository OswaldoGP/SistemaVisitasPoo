<?php

include "crud.php";
// se obtienen los datos del formulario para mandarlos a el metodo de guardar 
$nombreC = $_POST['nombre_completo'];
$personaV = $_POST['persona_visitada'];
$fecha = $_POST['fecha'];
$horaEntrada = $_POST['hora_entrada'];
$horaSalida = $_POST['hora_salida'];

$crud = new Crud();

if($crud->guardar($nombreC, $personaV, $fecha, $horaEntrada, $horaSalida)){
    header("Location:index.php");
} else {
    echo "no se guardo";
}
    
