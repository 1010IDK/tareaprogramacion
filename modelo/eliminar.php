<?php
// Validar que la cédula venga por GET y sea numérica
if (!isset($_GET['cedula']) || !is_numeric($_GET['cedula'])) {
    die("Cédula inválida o no especificada.");
}

$cedula = (int) $_GET['cedula']; // convertir a entero

require 'conex.php';
conectar(); // esto inicializa la variable global $con
global $con; // accedemos a ella

// Verificar si la conexión fue exitosa
if (!$con) {
    die("Error al conectar a la base de datos.");
}

// Preparar y ejecutar la eliminación
$stmt = $con->prepare("DELETE FROM usuario WHERE cedula = ?");
$stmt->bind_param("i", $cedula);

if ($stmt->execute()) {
    if ($stmt->affected_rows > 0) {
        echo "Registro eliminado correctamente.";
    } else {
        echo "No se encontró un registro con esa cédula.";
    }
} else {
    echo "Error al eliminar el registro: " . $stmt->error;
}

// Cerrar conexiones
$stmt->close();
desconectar();
?>
<!DOCTYPE html>
<html lang="en">
<body>
	<tr>
		<br><td colspan="6" class="izquierda"><a href='../index.php'>Volver</a></td>
	</tr>
</body>
</html>