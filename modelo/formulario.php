<!DOCTYPE HTML PUBLIC "-//W3C//DTD HTML 4.0 Transitional//EN">
<?php
	error_reporting(0); // Ocultar warnings y notices
	if (is_null($_GET["ci"])){
		echo "Cargando un nuevo registro...<br />";
	}else{
		include_once("conex.php");
		conectar();
		$sql="select * from usuario where cedula = ".$_GET["ci"];
		//echo $sql;
		$rs=$con->query($sql);
		while ($row = $rs->fetch_assoc()){
			$nombre=$row["nombrecompleto"];
			$cedula=$row["cedula"];
			$login=$row["login"];
			$clave=$row["clave"];
		}
		if ($_GET["op"] == "m")
			echo "Modificando	...<br />";
	}
?>
<html>
<head>
<title></title>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8">
<meta name="vs_targetSchema" content="http://schemas.microsoft.com/intellisense/ie5">
</head>
<body>
<?php if ($_GET["op"]!= "m"){ ?>
	<form action="cargar.php" method="post">
<?php }elseif ($_GET["op"]== "m"){ ?>
	<form action="actualizar.php" method="post">
<?php } ?>
<table border="1">
<tr>
	<th colspan="2" align="center">Datos del Usuario</th>
</tr>
<tr>
	<th>Dato</th>
	<th>Valor</th>
</tr>
<tr>
<td align="right">Nombre:</td><td><input type="text" size="30" id="nombre" name="nombre" value="<?php echo $nombre ?>" /></td>
</tr>
<tr>
<td align="right">Cedula:</td><td><input type="text" size="20" id="cedula" name="cedula" maxlength="8" value="<?php echo $cedula ?>" /></td>
</tr>
<tr>
<td align="right">Login:</td><td><input type="text" size="20" id="login" name="login" maxlength="20" value="<?php echo $login ?>" /></td>
</tr>
<tr>
<td align="right">Clave:</td><td><input type="password" size="20" id="clave" name="clave" maxlength="20" value="<?php echo $clave ?>" /></td>
</tr>
<tr>
<td align="right">Nivel:</td>
<td>
<select id="nivel" name="nivel">
	<option value="" selected>Seleccione...</option>
	<option value="usuario">usuario</option>
	<option value="administrador">administrador</option>
</select>
<tr>
<td>&nbsp;</td>
	<td><input type='submit' value='Enviar' /><input type="reset" value="cancelar" /></td>
</tr>
</td>
</tr>
</table>

</form>
<a href='../index.php'>Volver</a> 
</body>
</html>