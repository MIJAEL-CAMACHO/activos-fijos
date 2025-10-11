<?php
$conn = new mysqli("localhost", "root", "", "login_db");
if ($conn->connect_error) {
    die("❌ Conexión fallida: " . $conn->connect_error);
}

if (!isset($_GET['identificador'])) {
    die("❌ No se especificó identificador para eliminar.");
}

$identificador = $_GET['identificador'];

$sql = "DELETE FROM rubros_activos WHERE identificador = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $identificador);

if ($stmt->execute()) {
    header("Location: ver_rubros.php");
    exit;
} else {
    echo "❌ Error al eliminar: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
