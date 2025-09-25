<?php
	error_reporting(0);
	$nombre = $_POST["nombre"];
	$cedula = $_POST["cedula"];
	$login = $_POST["login"];
	$clave = $_POST["clave"];
	$nivel = $_POST["nivel"];
	
	include_once("conex.php");
	conectar();
	$sql = "INSERT INTO usuario (cedula, nombrecompleto, login, clave, nivel) VALUES ($cedula,'$nombre','$login','$clave','$nivel')";
	if($con->query($sql) === TRUE){
		echo "Registro cargado";
	}else
		echo "Datos no cargados";
	echo "<BR /><a href='../index.php'>Volver</a>";
?>