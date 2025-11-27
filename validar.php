<?php
   $conexion = mysqli_connect("localhost", "root", "", "regalosnavidad");
 if($_POST){
    $nombre = $_POST['nombre'];
    $regalo = $_POST['regalo'];

    mysqli_query($conexion, "INSERT INTO regalos(Nombre, regalo) VALUES ('$nombre','$regalo')") or die(mysql_error);
        echo 'regalo registrado!!';

        }
?>