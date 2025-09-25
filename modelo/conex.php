<?php
	$con; // variable global para la conexion 
	function conectar(){
		$servidor = "localhost";
		$usuario = "root";
		$password = "";
		$base_datos = "usuarios";
		
		// Crear conexión
		global $con;
		$con = new mysqli($servidor, $usuario, $password, $base_datos);

		// Verificar conexión
		if ($con->connect_error) {
			die("Conexión fallida - ERROR de conexión: " . $con->connect_error);
		}
		//echo "Conexión OK";
	}
	function desconectar(){
	 	global $con;
		$con->close();
	 }
?>