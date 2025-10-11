<?php
require('fpdf/fpdf.php');
include 'conexion.php';

$rubro = $_GET['rubro'] ?? '';
$estado = $_GET['estado'] ?? 'ALTA';

$sql = "SELECT * FROM registro_activos WHERE id_rubro=? AND estado=?";
$stmt = $conexion->prepare($sql);
$stmt->bind_param("is", $rubro, $estado);
$stmt->execute();
$result = $stmt->get_result();

$pdf = new FPDF();
$pdf->AddPage();
$pdf->SetFont('Arial','B',14);
$pdf->Cell(0,10,'Reporte de Activos Fijos',0,1,'C');
$pdf->Ln(5);

$pdf->SetFont('Arial','B',10);
$pdf->Cell(20,10,'ITEM',1);
$pdf->Cell(60,10,'Descripcion',1);
$pdf->Cell(20,10,'Cant',1);
$pdf->Cell(30,10,'Valor',1);
$pdf->Cell(30,10,'Dep. Acum.',1);
$pdf->Cell(25,10,'Estado',1);
$pdf->Ln();

$pdf->SetFont('Arial','',10);
while($row = $result->fetch_assoc()) {
  $pdf->Cell(20,10,$row['item'],1);
  $pdf->Cell(60,10,$row['descripcion'],1);
  $pdf->Cell(20,10,$row['cantidad'],1);
  $pdf->Cell(30,10,$row['valor_inicial'],1);
  $pdf->Cell(30,10,$row['depreciacion_acumulada'],1);
  $pdf->Cell(25,10,$row['estado'],1);
  $pdf->Ln();
}

$pdf->Output();
