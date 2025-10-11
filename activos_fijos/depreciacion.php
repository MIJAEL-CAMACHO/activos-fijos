<?php
// --- Actualización automática de depreciación ---
$query_depreciacion = "SELECT id, valor_inicial, vida_util, depreciacion_acumulada FROM registro_activos";
$result_depreciacion = $conexion->query($query_depreciacion);

if ($result_depreciacion) {
    while ($activo = $result_depreciacion->fetch_assoc()) {
        $id = $activo['id'];
        $valor_inicial = (float)$activo['valor_inicial'];
        $vida_util = (int)$activo['vida_util'];
        $depreciacion_actual = (float)$activo['depreciacion_acumulada'];

        if ($vida_util > 0) {
            $depreciacion_anual = $valor_inicial / $vida_util;

            // Sumar a la depreciación acumulada
            $nueva_depreciacion = $depreciacion_actual + $depreciacion_anual;

            // Limitar a valor inicial
            if ($nueva_depreciacion > $valor_inicial) {
                $nueva_depreciacion = $valor_inicial;
            }

            // Actualizar en la BD
            $stmt_update = $conexion->prepare("UPDATE registro_activos SET depreciacion_acumulada = ? WHERE id = ?");
            $stmt_update->bind_param("di", $nueva_depreciacion, $id);
            $stmt_update->execute();
            $stmt_update->close();
        }
    }
}
?>
