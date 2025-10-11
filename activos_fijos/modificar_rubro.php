<?php
$conn = new mysqli("localhost", "root", "", "login_db");
if ($conn->connect_error) {
    die("❌ Conexión fallida: " . $conn->connect_error);
}

// Si se envió el formulario para actualizar
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $identificador = $_POST['identificador'];
    $nombre_rubro = $_POST['nombre_rubro'];
    $sujeto = $_POST['sujeto_depreciacion'];
    $vida = $_POST['vida_util'];

    $sql = "UPDATE rubros_activos SET nombre_rubro=?, sujeto_depreciacion=?, vida_util=? WHERE identificador=?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("siis", $nombre_rubro, $sujeto, $vida, $identificador);

    if ($stmt->execute()) {
        echo "<h2>✅ Registro actualizado correctamente</h2>";
        echo "<a href='ver_rubros.php'>📋 Volver a tabla de rubros</a>";
    } else {
        echo "❌ Error al actualizar: " . $stmt->error;
    }
    $stmt->close();
    $conn->close();
    exit;
}

// Mostrar formulario para editar, cargando datos según identificador enviado por GET
if (!isset($_GET['identificador'])) {
    echo "❌ No se especificó identificador para modificar.";
    exit;
}

$identificador = $_GET['identificador'];

$sql = "SELECT identificador, nombre_rubro, sujeto_depreciacion, vida_util FROM rubros_activos WHERE identificador = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $identificador);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "❌ No se encontró el rubro con identificador: " . htmlspecialchars($identificador);
    exit;
}

$row = $result->fetch_assoc();

?>

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Modificar Rubro de Activos Fijos</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      margin: 40px;
      background-color: #f2f2f2;
    }
    form {
      background: white;
      padding: 20px;
      border: 1px solid #ccc;
      max-width: 400px;
      margin: auto;
    }
    label {
      display: block;
      margin-top: 15px;
    }
    input, select, button {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
    }
    .botones {
      display: flex;
      justify-content: space-between;
      margin-top: 20px;
    }
  </style>
</head>
<body>

<form action="modificar_rubro.php" method="POST">
  <h2>MODIFICAR RUBRO DE ACTIVOS FIJOS</h2>
  <label>Identificador:
    <input type="text" name="identificador" value="<?= htmlspecialchars($row['identificador']) ?>" readonly>
  </label>
  <label>Nombre de Rubro:
    <input type="text" name="nombre_rubro" value="<?= htmlspecialchars($row['nombre_rubro']) ?>" required>
  </label>
  <label>Sujeto a Depreciación:
    <select name="sujeto_depreciacion" required>
      <option value="1" <?= $row['sujeto_depreciacion'] ? 'selected' : '' ?>>Sí</option>
      <option value="0" <?= !$row['sujeto_depreciacion'] ? 'selected' : '' ?>>No</option>
    </select>
  </label>
  <label>Vida Útil (años):
    <input type="number" name="vida_util" min="1" value="<?= htmlspecialchars($row['vida_util']) ?>" required>
  </label>

  <div class="botones">
    <button type="submit">Guardar Cambios</button>
    <button type="button" onclick="window.location.href='ver_rubros.php'">Cancelar</button>
  </div>
</form>

</body>
</html>
