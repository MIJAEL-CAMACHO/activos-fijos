<?php
include 'conexion.php';

$rubro = $_GET['rubro'] ?? '';
$estado = $_GET['estado'] ?? 'ALTA';

header("Content-Type: application/vnd.ms-excel");
header("Content-Disposition: attachment; filename=activos_fijos.xls");

$sql = "SELECT * FROM registro_activos WHERE id_rubro=? AND estado=?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("is", $rubro, $estado);
$stmt->execute();
$result = $stmt->get_result();

echo "ITEM\tDESCRIPCION\tCANTIDAD\tVALOR INICIAL\tDEP. ACUMULADA\tESTADO\n";
while($row = $result->fetch_assoc()) {
  echo $row['item']."\t".$row['descripcion']."\t".$row['cantidad']."\t".$row['valor_inicial']."\t".$row['depreciacion_acumulada']."\t".$row['estado']."\n";
}
