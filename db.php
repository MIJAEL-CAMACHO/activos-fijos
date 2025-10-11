<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "activos_fijos";

$conn = mysqli_connect($host, $user, $pass, $dbname);

if (!$conn) {
    die("Conexión fallida: " . mysqli_connect_error());
}
?>
