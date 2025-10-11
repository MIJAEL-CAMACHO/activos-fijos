<?php
include 'conexion.php';

$rubro = $_GET['rubro'] ?? '';
$estado = $_GET['estado'] ?? 'ALTA';

$sql = "SELECT * FROM registro_activos WHERE id_rubro=? AND estado=?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("is", $rubro, $estado);
$stmt->execute();
$result = $stmt->get_result();

echo "<h2>Reporte de Activos Fijos</h2>";
echo "<table border='1' cellpadding='5'>
<tr>
<th>ITEM</th><th>DESCRIPCION</th><th>CANTIDAD</th>
<th>VALOR INICIAL</th><th>DEP. ACUMULADA</th><th>ESTADO</th>
</tr>";

while($row = $result->fetch_assoc()) {
  echo "<tr>
    <td>".$row['item']."</td>
    <td>".$row['descripcion']."</td>
    <td>".$row['cantidad']."</td>
    <td>".$row['valor_inicial']."</td>
    <td>".$row['depreciacion_acumulada']."</td>
    <td>".$row['estado']."</td>
  </tr>";
}
echo "</table>";
?>
<script>window.print();</script>
