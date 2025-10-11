<?php
// Conectar a MySQL
$conexion = new mysqli("localhost", "root", "", "activos_fijos");

// Verifica conexión
if ($conexion->connect_error) {
    die("❌ Error en la conexión: " . $conexion->connect_error);
}

// Captura los datos del formulario
$identificador = $_POST['id'];
$nombre = $_POST['nombre'];
$depreciacion = $_POST['depreciacion'];
$vida = $_POST['vida'];

// Inserta los datos en la tabla rubro_activos
$sql = "INSERT INTO rubros_activos (identificador, nombre_rubro, sujeto_depreciacion, vida_util) VALUES (?, ?, ?, ?)";
$stmt = $conexion->prepare($sql);

if ($stmt) {
    $stmt->bind_param("issi", $identificador, $nombre, $depreciacion, $vida);

    if ($stmt->execute()) {
        // Redirige al menú si se registra con éxito
        header("Location: ../index.html"); 
        exit();
    } else {
        echo "❌ Error al ejecutar la consulta: " . $stmt->error;
    }    

    $stmt->close();
} else {
    echo "❌ Error en la preparación de la consulta: " . $conexion->error;
}

$conexion->close();
?>
