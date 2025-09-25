<?php
	include_once("conex.php");
	conectar();
	$sql="select * from usuario";
	$rs=$con->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="stylesheet" href="../css/piel.css">
	<title>Listar</title>
</head>
<body>
	<div class="flexbox-align">
	<table class="styled-table">
		<thead>
			<tr>
				<th>Nombre de usuario</th>
				<th>Cedula</th>
				<th>Login</th>
				<th>Nivel Usuario</th>
				<th colspan="3">Edicion</th>
			</tr>
		</thead>
		<tbody>
			<?php
				if($rs->num_rows>0){
				while ($row = $rs->fetch_assoc()){
			?>
			<tr>
				<td><?php echo $row["nombrecompleto"] ?></td>
				<td><?php echo $row["cedula"] ?></td>
				<td><?php echo $row["login"] ?></td>
				<td><?php echo $row["nivel"] ?></td>
				<td><a href="formulario.php?ci=<?php echo $row["cedula"]?>&op=m"><input type='button' name='modificar' value='modificar' /></a></td>
				<td><a href="eliminar.php?cedula=<?php echo $row["cedula"]?>"><input type='button' name='eliminar' value='eliminar' /></a></td>
				<td><a href="reportes.php?cedula=<?php echo $row["cedula"]?>"><input type='button' name='reporte' value='reporte' /></a></td>
			</tr>
			<?php
				}
			}
			?>
			<tr>
				<td colspan="7" class="izquierda"><a href='../index.php'>Volver</a></td>
			</tr>
			<tr>
				<td colspan="7" class="reporte-grupal"><a href='reportes.php'>Reporte general</a></td>
			</tr>
		</tbody>
	</table>
	</div>
	
</body>
</html>