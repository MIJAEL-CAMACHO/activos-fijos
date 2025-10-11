<?php
$conn = new mysqli("localhost", "root", "", "login_db");
if ($conn->connect_error) die("Error de conexión: " . $conn->connect_error);

$usuario = 'admin';
$password = '12345';
$hash = password_hash($clave_plana, PASSWORD_DEFAULT);

$sql = "INSERT INTO usuarios (usuario, password) VALUES (?, ?)";
$stmt = $conn->prepare($sql);
$stmt->bind_param("ss", $usuario, $hash);
$stmt->execute();

if ($stmt->affected_rows === 1) {
    echo "✅ Usuario registrado correctamente.";
} else {
    echo "❌ Error al registrar usuario: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
