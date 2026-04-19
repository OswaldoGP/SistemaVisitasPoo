<?php

    // la conexion para nuestra bd
    class conexion {
        public function conectar(){
            return mysqli_connect(
                "localhost",
                "root",
                "",
                "sistemavisitas");
        }
    }

?>