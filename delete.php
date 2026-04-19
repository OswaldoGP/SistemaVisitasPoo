<?php //eliminar ?>

<?php

include "crud.php";
// se obitiene el id por get y se manda como parametro a el metodo eliminar
$crud = new crud();
$id = $_GET['id'];


if($crud->eliminar($id)){
    header("Location:index.php");
} else {
    echo "Error al borrar";
}