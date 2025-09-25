<?php
    $nombre = $_POST["nombre"];
    $cedula = $_POST["cedula"];
    $login = $_POST["login"];
    $clave = $_POST["clave"];
    $nivel = $_POST["nivel"];

    include_once("conex.php");
    conectar();

    global $con;

    $sql = "UPDATE usuario SET cedula='$cedula', nombrecompleto='$nombre', login='$login', clave='$clave', nivel='$nivel' WHERE cedula='$cedula'";
    if($con->query($sql) === TRUE){
        echo "Registro actualizado";
    }else{
        echo "Datos no actualizados: " . $con->error;
    }
    echo "<BR /><a href='listar.php'>Volver</a>";
?>