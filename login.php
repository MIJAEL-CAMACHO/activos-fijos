<?php

include 'db.php';

$usuario = $_POST['usuario'];
$password = $_POST['password'];

$query = "SELECT * FROM usuarios WHERE usuario='$usuario' AND password='$password'";
$result = mysqli_query($conn, $query);

if (mysqli_num_rows($result) == 1) {
    // Login correcto
    header("Location: activos_fijos/index.html");
    exit();
} else {
    // Login incorrecto
    header("Location: login.html?error=1");
    exit();
}
?>
