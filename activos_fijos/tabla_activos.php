<?php
// Conexión
$conexion = new mysqli("localhost", "root", "", "activos_fijos");
if ($conexion->connect_error) {
    die("❌ Error en la conexión: " . $conexion->connect_error);
}

// Obtener fecha actual en español
$meses = [
    1 => "Enero", 2 => "Febrero", 3 => "Marzo", 4 => "Abril",
    5 => "Mayo", 6 => "Junio", 7 => "Julio", 8 => "Agosto",
    9 => "Septiembre", 10 => "Octubre", 11 => "Noviembre", 12 => "Diciembre"
];

$dia = date('d');
$mes = $meses[(int)date('m')];
$anio = date('Y');

$fecha_actual = "$dia de $mes de $anio";

// Procesar formulario de nuevo activo
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['nuevo_activo'])) {
    // Obtener el siguiente número de ITEM para el rubro seleccionado
$rubro_id = $_POST['rubro_id'];
$result = $conexion->query("SELECT MAX(item) AS ultimo_item FROM registro_activos WHERE rubro_id = $rubro_id");

$ultimo_item = 0;
if ($row = $result->fetch_assoc()) {
    $ultimo_item = (int)$row['ultimo_item'];
}

$nuevo_item = $ultimo_item + 1;

    $stmt = $conexion->prepare("INSERT INTO registro_activos (item, descripcion, cantidad, unidad, situacion, fecha_inicial, valor_inicial, depreciacion_acumulada, estado, observaciones, rubro_id) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->bind_param(
    "isisssddssi"
    ,
    $nuevo_item,
    $_POST['descripcion'],
    $_POST['cantidad'],
    $_POST['unidad'],
    $_POST['situacion'],
    $_POST['fecha_inicial'],
    $_POST['valor_inicial'],
    $_POST['depreciacion_acumulada'],
    $_POST['estado'],
    $_POST['observaciones'],
    $_POST['rubro_id']
);

    $stmt->execute();
    $stmt->close();

    header("Location: " . $_SERVER['PHP_SELF'] . "?rubro=" . urlencode($_POST['id_rubro']) . "&estado=" . urlencode($_POST['estado']));
    exit;
}

$rubros = $conexion->query("SELECT id, nombre_rubro FROM rubros_activos");

$rubro_seleccionado = $_GET['rubro'] ?? '';
$estado = $_GET['estado'] ?? 'ALTA';
$mostrar_formulario = isset($_GET['nuevo']);

if ($rubro_seleccionado !== '') {
    $query_activos = "SELECT * FROM registro_activos WHERE rubro_id = ? AND estado = ?";
    $stmt_activos = $conexion->prepare($query_activos);
    $stmt_activos->bind_param("is", $rubro_seleccionado, $estado);
    $stmt_activos->execute();
    $activos_resultado = $stmt_activos->get_result();
} else {
    $activos_resultado = null;
}

$nombre_rubro = 'Todos';
if (!empty($rubro_seleccionado)) {
    $stmt_nombre = $conexion->prepare("SELECT nombre_rubro FROM rubros_activos WHERE id = ?");
    $stmt_nombre->bind_param("i", $rubro_seleccionado);
    $stmt_nombre->execute();
    $stmt_nombre->bind_result($nombre_rubro);
    $stmt_nombre->fetch();
    $stmt_nombre->close();
}
$estado_nombre = !empty($estado) ? strtoupper($estado) : 'TODOS';

?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<link rel="stylesheet" href="CSS/style.css">
<title>Activos Fijos</title>
<style>
  body { font-family: Arial, sans-serif; margin: 20px; }
  h2 {
  text-align: center;
  font-size: 35px;
  color: white;
}
  h2 small {
  color: white;
}
  select, input, button { 
  padding: 3px; 
  margin: 5px; 
}
  table { 
  border-collapse: collapse; 
  margin-top: 15px; 
}
  th, td { 
  border: 1px solid #000000ff; 
  padding: 3px; 
  text-align: center; 
}
  th { 
  background-color: #ffffffff; 
}
  .nuevo-btn {
    padding: 10px 15px; background-color: #28a745;
    color: white; border: none; border-radius: 5px;
    cursor: pointer; margin-left: 10px;
  }
  .horizontal-form {
    position: relative;
    display: flex;
    align-items: center;
    gap: 5px;
    margin-bottom: 10px;
    color: #fff;
    left: 30px;
  }
  .contenedor-superpuesto {
    position: relative;
    width: 100%;
    min-height: 400px;
  }
  #nuevo-activo-form {
    position: relative;
    z-index: 2;
    background: white;
    padding: 15px;
    border-radius: 6px;
    box-shadow: 0 0 10px rgba(0,0,0,0.3);
    width: 320px;
    margin: 0 auto 20px auto;
    display: flex;
    flex-direction: column;
    gap: 10px;
  }
  #nuevo-activo-form a.cerrar-formulario {
    position: absolute;
    top: 3px;
    right: 3px;
    background: #dc3545;
    color: white;
    padding: 5px 10px;
    border-radius: 50%;
    text-decoration: none;
    font-weight: bold;
    font-size: 16px;
    box-shadow: 0 0 5px rgba(0,0,0,0.3);
    z-index: 10;
  }
  #nuevo-activo-form label {
    font-weight: bold;
    margin-bottom: 0px;
  }
  #nuevo-activo-form input[type="text"],
  #nuevo-activo-form input[type="number"],
  #nuevo-activo-form input[type="date"] {
    padding: 6px;
    border: 1px solid #ccc;
    border-radius: 4px;
    width: 100%;
    box-sizing: border-box;
  }
  #nuevo-activo-form button {
    background-color: #28a745;
    color: white;
    border: none;
    padding: 10px;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
  }
  .tabla-activos {
    position: absolute;
    top: 0;
    left: 50%;
    transform: translateX(-50%);
    width: 90%;
    max-height: 450px;
    overflow-y: auto;
    background: #f9f9f9;
    border: 1px solid #ffffffff;
    border-radius: 6px;
    z-index: 1;
    opacity: 0.7;
    padding-top: 10px;
  }
  .tabla-activos th, .tabla-activos td {
    padding: 6px 4px;
    font-size: 13px;
  }
  .tabla-activos::-webkit-scrollbar {
    width: 8px;
  }
  .tabla-activos::-webkit-scrollbar-thumb {
    background-color: rgba(32, 32, 32, 0.2);
    border-radius: 4px;
  }
  .debug-msg {
    position: absolute;
    top: 50px;
    left: 50%;
    transform: translateX(-50%);
    z-index: 1;
    opacity: 0.5;
    font-style: italic;
    color: #666;
    background: #f9f9f9;
    padding: 10px 20px;
    border-radius: 6px;
  }
  
 .form-scroll-wrapper {
  max-height: 300px;
  overflow-y: auto;
  overflow-x: hidden; /* ❗ Esto evita el scroll horizontal */
  margin-bottom: 20px;
}

/* Personaliza el scroll */
.form-scroll-wrapper::-webkit-scrollbar {
  width: 8px;
}
.form-scroll-wrapper::-webkit-scrollbar-thumb {
  background-color: rgba(0, 0, 0, 0.3);
  border-radius: 4px;
}

#nuevo-activo-form {
  max-width: 320px;
  width: 100%;
  overflow-x: hidden; /* ❗ Oculta scroll horizontal */
  box-sizing: border-box;
}

/* Canvas de partículas */
html, body {
  margin: 0;
  padding: 0;
  overflow: hidden;
  height: 100%;
}

canvas#background {
  position: fixed;
  top: 0;
  left: 0;
  z-index: -1;
  width: 100vw;
  height: 100vh;
  display: block;
}

/* Asegúrate que los contenedores tengan z-index positivo */
.contenedor-superpuesto {
  position: relative;
  width: 100%;
  min-height: 400px;
  z-index: 1; /* importante que sea mayor que el canvas */
}

.btn-logout {
    position: fixed;
    top: 15px;
    right: 15px;
    background: rgba(203, 199, 199, 0.2);
    padding: 8px 12px;
    border-radius: 6px;
    display: flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    color: white;
    font-weight: bold;
    z-index: 10;
    cursor: pointer;
    transition: background 0.3s ease;
  }

.btn-logout:hover {
  background: rgba(203, 199, 199, 0.4);
}


/* Contenedor de los botones abajo */
#export-buttons {
  position: fixed;
  bottom: 30px;
  right: 30px; /* ✅ Alineado a la derecha */
  display: flex;
  gap: 20px;
  z-index: 1000;
}


/* Botón dinámico */
.export-btn {
  display: flex;
  align-items: center;
  gap: 10px;
  background: #052f57ff;
  border: none;
  padding: 4px 4px;
  border-radius: 20px;
  font-size: 13px;
  font-weight: 60;
  color: #ffffffff;
  cursor: pointer;
  box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
  transition: all 0.3s ease, box-shadow 0.4s ease;
  position: relative;
  overflow: hidden;
}

/* Íconos PNG */
.export-btn img {
  width: 24px;
  height: 24px;
  transition: transform 0.3s ease;
}

/* Efecto hover */
.export-btn:hover {
  background: linear-gradient(135deg, #00c9ff, #92fe9d);
  color: #000000ff;
  transform: translateY(-3px);
  box-shadow: 0 8px 24px rgba(0, 0, 0, 0.2);
}

.export-btn:hover img {
  transform: scale(1.2);
  filter: brightness(0) invert(1); /* Cambia el ícono a blanco */
}

/* Responsive para móvil */
@media (max-width: 900px) {
  #export-buttons {
    flex-direction: column;
    gap: 15px;
  }

  .export-btn {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    padding: 10px;
    justify-content: center;
  }

  .export-btn span {
    display: none; /* Oculta el texto */
  }

  .export-btn img {
    width: 28px;
    height: 28px;
  }
}


</style>
<script>
function calcularDepreciacion() {
  const valor = parseFloat(document.getElementById('valor_inicial').value) || 0;
  const vida_util = parseFloat(document.getElementById('vida_util').value) || 0;
  const resultado = vida_util > 0 ? (valor / vida_util).toFixed(2) : 0;
  document.getElementById('depreciacion_acumulada').value = resultado;
}
</script>
</head>
<body>
<a href="index.html" class="btn-logout" title="Cerrar sesión">
    <img src="icono/cerrar.png" alt="Cerrar sesión" width="24" height="24" />
</a>
<!-- Canvas de partículas de fondo -->
<canvas id="background"></canvas>

<h2>ACTIVOS FIJOS<br>
<small>Al <?= $fecha_actual ?> (Expresado en Bolivianos)</small></h2>

<form method="GET" class="horizontal-form">
  <label for="rubro">Rubro:</label>
  <select name="rubro" id="rubro" onchange="this.form.submit()">
    <option value="">-- Selecciona un rubro --</option>
    <?php while ($row = $rubros->fetch_assoc()): ?>
      <option value="<?= htmlspecialchars($row['id']) ?>" <?= ($rubro_seleccionado == $row['id']) ? 'selected' : '' ?>>
        <?= htmlspecialchars($row['nombre_rubro']) ?>
      </option>
    <?php endwhile; ?>
  </select>

  <label for="estado">Estado:</label>
  <select name="estado" id="estado" onchange="this.form.submit()">
    <option value="ALTA" <?= $estado == 'ALTA' ? 'selected' : '' ?>>ALTA</option>
    <option value="BAJA" <?= $estado == 'BAJA' ? 'selected' : '' ?>>BAJA</option>
    <option value="TRANSFERIDO" <?= $estado == 'TRANSFERIDO' ? 'selected' : '' ?>>TRANSFERIDO</option>
  </select>

  <?php if ($rubro_seleccionado): ?>
    <input type="hidden" name="nuevo" value="1">
    <button type="submit" class="nuevo-btn">➕ Nuevo</button>
  <?php endif; ?>
</form>

<?php if ($rubro_seleccionado): ?>
<div class="contenedor-superpuesto">

  <?php if ($mostrar_formulario): ?>
 <form id="nuevo-activo-form" method="POST" autocomplete="off">
  <a href="<?= $_SERVER['PHP_SELF'] . '?rubro=' . urlencode($rubro_seleccionado) . '&estado=' . urlencode($estado) ?>" class="cerrar-formulario" title="Cerrar formulario">✖</a>

  <input type="hidden" name="nuevo_activo" value="1">
  <input type="hidden" name="rubro_id" value="<?= htmlspecialchars($rubro_seleccionado) ?>">
  <input type="hidden" name="estado" value="<?= htmlspecialchars($estado) ?>">

  <div class="form-scroll-wrapper">
    
    <label for="descripcion">DESCRIPCIÓN</label>
    <input type="text" id="descripcion" name="descripcion" required>

    <label for="cantidad">CANTIDAD</label>
    <input type="number" id="cantidad" name="cantidad" required>

    <label for="unidad">UNIDAD</label>
    <input type="text" id="unidad" name="unidad" required>

    <label for="situacion">SITUACIÓN</label>
    <input type="text" id="situacion" name="situacion" required>

    <label for="fecha_inicial">FECHA INICIAL</label>
    <input type="date" id="fecha_inicial" name="fecha_inicial" required>

    <label for="valor_inicial">VALOR INICIAL</label>
    <input type="number" step="0.01" id="valor_inicial" name="valor_inicial" required oninput="calcularDepreciacion()">

    <label for="vida_util">VIDA ÚTIL (años)</label>
    <input type="number" step="1" id="vida_util" name="vida_util" required oninput="calcularDepreciacion()">

    <label for="depreciacion_acumulada">DEP. ACUM. INIC.</label>
    <input type="number" step="0.01" id="depreciacion_acumulada" name="depreciacion_acumulada" readonly>

    <label for="observaciones">OBSERVACIONES</label>
    <input type="text" id="observaciones" name="observaciones">
  </div>

  <button type="submit">Guardar</button>
</form>

  <?php endif; ?>
<div id="export-buttons">
  <button class="export-btn" onclick="exportTableToExcel('tabla-activos')">
    <img src="icono/exel.png" alt="Excel">
    <span>Exportar a Excel</span>
  </button>

  <button class="export-btn" onclick="exportTableToPDF()">
    <img src="icono/pdf.png" alt="PDF">
    <span>Exportar a PDF</span>
  </button>

  <button class="export-btn" onclick="printTable('tabla-activos')">
    <img src="icono/impri.png" alt="Imprimir">
    <span>Imprimir</span>
  </button>
</div>


<!-- Font Awesome CDN -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">


  <?php if ($activos_resultado && $activos_resultado->num_rows > 0): ?>
  <table class="tabla-activos" id="tablaActivos">
  <thead>
    <tr>
    <th>ITEM</th>
    <th>DESCRIPCIÓN</th>
    <th>CANT</th>
    <th>UNIDAD</th>
    <th>SITUACIÓN</th>
    <th>FECHA INICIAL</th>
    <th>VALOR INICIAL</th>
    <th>DEP. ACUM. INIC.</th>
    <th>ESTADO</th>
    <th>OBSERVACIONES</th>
    <th>EDITAR</th> <!-- NUEVO -->
    <th>ELIMINAR</th> <!-- NUEVO -->
    </tr>
  </thead>

   <tbody>
  <?php while ($activo = $activos_resultado->fetch_assoc()): ?>
  <tr>
    <td><?= htmlspecialchars($activo['item']) ?></td>
    <td><?= htmlspecialchars($activo['descripcion']) ?></td>
    <td><?= htmlspecialchars($activo['cantidad']) ?></td>
    <td><?= htmlspecialchars($activo['unidad']) ?></td>
    <td><?= htmlspecialchars($activo['situacion']) ?></td>
    <td><?= htmlspecialchars($activo['fecha_inicial']) ?></td>
    <td><?= htmlspecialchars($activo['valor_inicial']) ?></td>
    <td><?= htmlspecialchars($activo['depreciacion_acumulada']) ?></td>
    <td><?= htmlspecialchars($activo['estado']) ?></td>
    <td><?= htmlspecialchars($activo['observaciones']) ?></td>

    <!-- NUEVOS BOTONES -->
    <td>
  <a href="editar.php?id=<?= $activo['id'] ?>">
    <img src="icono/editar.png" alt="Editar" style="width:20px; height:20px;">
  </a>
</td>
<td>
  <a href="eliminar.php?id=<?= $activo['id'] ?>" onclick="return confirm('¿Seguro que deseas eliminar este activo?')">
    <img src="icono/eliminar.png" alt="Eliminar" style="width:20px; height:20px;">
  </a>
</td>


  </tr>
  <?php endwhile; ?>
</tbody>

    </table>
  <?php else: ?>
    <p class="debug-msg">No hay activos registrados para este rubro en estado <?= htmlspecialchars($estado) ?>.</p>
  <?php endif; ?>

</div>
<?php endif; ?>


<script>

(function () {
  const canvas = document.getElementById('background');
  if (!canvas) return; // Evita errores si el elemento no está en el DOM aún

  const ctx = canvas.getContext('2d');
  let width, height;
  let particles = [];
  const maxDistance = 120;

  function resizeCanvas() {
    width = window.innerWidth;
    height = window.innerHeight;
    canvas.width = width;
    canvas.height = height;
  }

  class Particle {
    constructor() {
      this.x = Math.random() * width;
      this.y = Math.random() * height;
      this.radius = 3;
      this.vx = (Math.random() - 0.5) * 0.8;
      this.vy = (Math.random() - 0.5) * 0.8;
    }
    update() {
      this.x += this.vx;
      this.y += this.vy;
      if (this.x < 0 || this.x > width) this.vx *= -1;
      if (this.y < 0 || this.y > height) this.vy *= -1;
    }
    draw() {
      ctx.beginPath();
      const gradient = ctx.createRadialGradient(this.x, this.y, 0, this.x, this.y, this.radius);
      gradient.addColorStop(0, 'rgba(41, 128, 185, 1)');
      gradient.addColorStop(1, 'rgba(41, 128, 185, 0)');
      ctx.fillStyle = gradient;
      ctx.arc(this.x, this.y, this.radius, 0, Math.PI * 2);
      ctx.fill();
    }
  }

  function createParticles() {
    particles = [];
    const count = Math.floor((width + height) / 10);
    for (let i = 0; i < count; i++) {
      particles.push(new Particle());
    }
  }

  function connectParticles() {
    particles.forEach((p, i) => {
      for (let j = i + 1; j < particles.length; j++) {
        let dx = p.x - particles[j].x;
        let dy = p.y - particles[j].y;
        let dist = Math.hypot(dx, dy);
        if (dist < maxDistance) {
          let alpha = 1 - dist / maxDistance;
          ctx.strokeStyle = `rgba(52, 152, 219, ${alpha})`;
          ctx.lineWidth = 1;
          ctx.beginPath();
          ctx.moveTo(p.x, p.y);
          ctx.lineTo(particles[j].x, particles[j].y);
          ctx.stroke();
        }
      }
    });
  }

 function animate() {
  // Pintar fondo azul marino antes de dibujar partículas
  ctx.fillStyle = '#0b1c3c';  // Aquí cambias el color del fondo
  ctx.fillRect(0, 0, width, height);

  particles.forEach(p => {
    p.update();
    p.draw();
  });
  connectParticles();
  requestAnimationFrame(animate);
}

  function init() {
    resizeCanvas();
    createParticles();
    animate();
  }

  window.addEventListener('resize', () => {
    resizeCanvas();
    createParticles();
  });

  init();
})();

</script>
<script>
function exportTableToExcel(tableClass, filename = 'ActivosRegistrados.xlsx') {
  const table = document.querySelector(`.${tableClass}`);
  if (!table) return alert('Tabla no encontrada');

  // Clonar tabla para manipular sin afectar la original
  const cloneTable = table.cloneNode(true);

  // Eliminar columnas Editar (penúltima) y Eliminar (última)
  const rows = cloneTable.querySelectorAll('tr');
  rows.forEach(row => {
    // Eliminar últimas dos celdas (editar y eliminar)
    row.deleteCell(-1); // eliminar última celda
    row.deleteCell(-1); // eliminar penúltima celda
  });

  // Convertir tabla HTML a hoja de cálculo XLSX
  const wb = XLSX.utils.book_new();
  const ws = XLSX.utils.table_to_sheet(cloneTable);

  // Opcional: poner título arriba (en fila 1)
  XLSX.utils.sheet_add_aoa(ws, [["Activos Registrados"]], {origin: "A1"});
  // Mover toda la tabla hacia abajo una fila para dejar espacio al título
  XLSX.utils.sheet_add_aoa(ws, XLSX.utils.sheet_to_json(ws, {header:1, range:1}), {origin: "A2"});

  XLSX.utils.book_append_sheet(wb, ws, "Activos");

  XLSX.writeFile(wb, filename);
}

</script>

<!-- CDN jsPDF y html2canvas -->
<!-- jsPDF y autotable -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.25/jspdf.plugin.autotable.min.js"></script>

<!-- SheetJS para Excel -->
<script src="https://cdn.sheetjs.com/xlsx-latest/package/dist/xlsx.full.min.js"></script>

<script>
function exportTableToPDF() {
  const { jsPDF } = window.jspdf;
  const doc = new jsPDF('l', 'pt', 'a4'); // modo horizontal

  doc.setFontSize(18);
  doc.text("Activos Registrados", 40, 40);

  // Obtener la tabla original
  const table = document.querySelector('.tabla-activos');
  if (!table) return alert('Tabla no encontrada');

  // Construir datos para pdf sin las últimas dos columnas (Editar y Eliminar)
  const headers = [];
  const data = [];

  // Obtener encabezados, sin los dos últimos
  const ths = table.querySelectorAll('thead th');
  for (let i = 0; i < ths.length - 2; i++) {
    headers.push(ths[i].innerText.trim());
  }

  // Obtener filas de datos
  const trs = table.querySelectorAll('tbody tr');
  trs.forEach(tr => {
    const row = [];
    const tds = tr.querySelectorAll('td');
    for (let i = 0; i < tds.length - 2; i++) {
      row.push(tds[i].innerText.trim());
    }
    data.push(row);
  });

  // Usar autotable con los datos limpios
  doc.autoTable({
    head: [headers],
    body: data,
    startY: 60,
    styles: { fontSize: 9 },
    headStyles: { fillColor: [41, 128, 185] },
    margin: { left: 40, right: 40 }
  });

  doc.save('activos_registrados.pdf');
}
</script>
<script>
function printTable(tableClass) {
  const table = document.querySelector(`.${tableClass}`);
  if (!table) {
    alert('Tabla no encontrada');
    return;
  }

  // Clonar la tabla
  const tableClone = table.cloneNode(true);

  // Eliminar columnas 'Editar' y 'Eliminar'
  const headerRow = tableClone.querySelector('thead tr');
  const headers = headerRow.querySelectorAll('th');
  let colIndicesToRemove = [];

  headers.forEach((th, index) => {
    const text = th.textContent.trim().toLowerCase();
    if (text === 'editar' || text === 'eliminar') {
      colIndicesToRemove.push(index);
    }
  });

  // Eliminar columnas por índice
  const allRows = tableClone.querySelectorAll('tr');
  allRows.forEach(row => {
    colIndicesToRemove.sort((a, b) => b - a); // de derecha a izquierda
    colIndicesToRemove.forEach(index => {
      const cells = row.querySelectorAll('th, td');
      if (cells[index]) {
        cells[index].remove();
      }
    });
  });

  // Crear ventana de impresión
  const printWindow = window.open('', '', 'width=900,height=600');
  printWindow.document.write('<html><head><title>Imprimir Tabla</title>');
  printWindow.document.write('<style>');
  printWindow.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
  printWindow.document.write('h1, h3 { text-align: center; margin: 0; }');
  printWindow.document.write('h1 { font-size: 26px; font-weight: bold; margin-bottom: 10px; }');
  printWindow.document.write('h3 { font-size: 18px; margin-bottom: 5px; color: #333; }');
  printWindow.document.write('table { width: 100%; border-collapse: collapse; margin-top: 20px; }');
  printWindow.document.write('th, td { border: 1px solid #000; padding: 8px; text-align: center; font-size: 12px; }');
  printWindow.document.write('th { background-color: #f2f2f2; }');
  printWindow.document.write('</style>');
  printWindow.document.write('</head><body>');

  // Encabezado personalizado
  printWindow.document.write(`<h1>ACTIVOS REGISTRADOS</h1>`);
  printWindow.document.write(`<h3>Rubro: ${rubroNombre}</h3>`);
  printWindow.document.write(`<h3>Estado: ${estadoNombre}</h3>`);
  printWindow.document.write(`<h3>Fecha: ${fechaActual}</h3>`);

  // Agregar la tabla
  printWindow.document.write(tableClone.outerHTML);

  printWindow.document.write('</body></html>');
  printWindow.document.close();

  printWindow.focus();
  printWindow.print();
  printWindow.close();
}

const rubroNombre = <?= json_encode($nombre_rubro) ?>;
const estadoNombre = <?= json_encode($estado_nombre) ?>;
const fechaActual = <?= json_encode($fecha_actual) ?>;
</script>

</body>
</html>
