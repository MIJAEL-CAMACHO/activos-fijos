<?php
$conexion = new mysqli("localhost", "root", "", "activos_fijos");
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

if (!isset($_GET['id'])) {
    die("ID no especificado");
}

$id = (int)$_GET['id'];

$stmt = $conexion->prepare("DELETE FROM registro_activos WHERE id = ?");
$stmt->bind_param("i", $id);
if ($stmt->execute()) {
    header("Location: tabla_activos.php"); // Reemplaza "index.php" por tu archivo principal si se llama diferente
    exit;
} else {
    echo "❌ Error al eliminar el registro";
}
$stmt->close();
$conexion->close();
