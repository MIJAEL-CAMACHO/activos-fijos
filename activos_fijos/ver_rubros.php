<!-- rubros_registrados.php -->
<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Rubros Registrados</title>
  <style>
    body {
      font-family: Arial, sans-serif;
      background-color: #001f3f;
      color: white;
      padding: 20px;
    }
     canvas#background {
      position: fixed;
      top: 0;
      left: 0;
      width: 100vw;
      height: 100vh;
      z-index: -1;
      background-color: #001f3f;
    }
    table {
      width: 100%;
      max-width: 800px;
      margin: auto;
      border-collapse: collapse;
      background-color: rgba(255,255,255,0.1);
    }
    th, td {
      border: 1px solid #ccc;
      padding: 12px;
      text-align: center;
    }
    th {
      background-color: rgba(255,255,255,0.2);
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
</head>
<body>
  <canvas id="background"></canvas>
  <h2 style="text-align:center;">Rubros Registrados</h2>

  <div id="export-buttons" style="text-align:center; margin-bottom: 15px;">
  <button class="export-btn" onclick="exportTableToExcel('tabla-rubros')">
    <img src="icono/exel.png" alt="Excel" width="20">
    <span>Exportar a Excel</span>
  </button>

  <button class="export-btn" onclick="exportTableToPDF()">
    <img src="icono/pdf.png" alt="PDF" width="20">
    <span>Exportar a PDF</span>
  </button>

  <button class="export-btn" onclick="printTable('tabla-rubros')">
    <img src="icono/impri.png" alt="Imprimir" width="20">
    <span>Imprimir</span>
  </button>
</div>

<table id="tabla-rubros">
  <thead>
    <tr>
      <th>ID</th>
      <th>Nombre</th>
      <th>Depreciación</th>
      <th>Vida Útil (años)</th>
    </tr>
  </thead>
    <tbody>
      <?php
      // Conexión
      $conn = new mysqli("localhost", "root", "", "activos_fijos"); // CAMBIA el nombre de la BD

      if ($conn->connect_error) {
        die("<tr><td colspan='4'>Error de conexión a la base de datos</td></tr>");
      }

      $sql = "SELECT identificador, nombre_rubro, sujeto_depreciacion, vida_util FROM rubros_activos"; // CAMBIA el nombre de la tabla si es necesario
      $result = $conn->query($sql);

      if ($result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
          echo "<tr>
                  <td>{$row['identificador']}</td>
                  <td>{$row['nombre_rubro']}</td>
                  <td>{$row['sujeto_depreciacion']}</td>
                  <td>{$row['vida_util']}</td>
                </tr>";
        }
      } else {
        echo "<tr><td colspan='4'>No hay rubros registrados</td></tr>";
      }

      $conn->close();
      ?>
    </tbody>
  </table>
<a href="index.html" class="btn-logout" title="Cerrar sesión">
    <img src="icono/cerrar.png" alt="Cerrar sesión" width="24" height="24" />
</a>
<!-- ANIMACIÓN DE PARTÍCULAS -->
<script>
  const canvas = document.getElementById('background');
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
    for (let i = 0; i < particles.length; i++) {
      for (let j = i + 1; j < particles.length; j++) {
        let dx = particles[i].x - particles[j].x;
        let dy = particles[i].y - particles[j].y;
        let dist = Math.sqrt(dx * dx + dy * dy);
        if (dist < maxDistance) {
          let alpha = 1 - dist / maxDistance;
          ctx.strokeStyle = `rgba(52, 152, 219, ${alpha})`;
          ctx.lineWidth = 1;
          ctx.beginPath();
          ctx.moveTo(particles[i].x, particles[i].y);
          ctx.lineTo(particles[j].x, particles[j].y);
          ctx.stroke();
        }
      }
    }
  }

  function animate() {
    ctx.clearRect(0, 0, width, height);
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
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf-autotable/3.5.28/jspdf.plugin.autotable.min.js"></script>

<script>
function exportTableToExcel(tableID, filename = ''){
    var table = document.getElementById(tableID);
    var wb = XLSX.utils.table_to_book(table, {sheet:"Rubros"});
    XLSX.writeFile(wb, filename || 'rubros.xlsx');
}

function exportTableToPDF() {
    const { jsPDF } = window.jspdf;
    var doc = new jsPDF();
    doc.autoTable({ html: '#tabla-rubros' });
    doc.save('rubros.pdf');
}
function printTable(tableID) {
    const table = document.getElementById(tableID);
    if (!table) return alert('Tabla no encontrada');

    // Obtener la fecha actual
    const fechaActual = new Date().toLocaleDateString('es-ES');

    // Crear ventana de impresión
    const newWin = window.open('', '', 'width=900,height=600');
    newWin.document.write('<html><head><title>Imprimir Rubros</title>');
    newWin.document.write('<style>');
    newWin.document.write('body { font-family: Arial, sans-serif; margin: 20px; }');
    newWin.document.write('h1 { text-align: center; font-size: 24px; margin-bottom: 5px; }');
    newWin.document.write('h3 { text-align: center; font-size: 16px; margin-bottom: 20px; color: #333; }');
    newWin.document.write('table { width: 100%; border-collapse: collapse; margin-top: 10px; }');
    newWin.document.write('th, td { border: 1px solid #000; padding: 8px; text-align: center; font-size: 12px; }');
    newWin.document.write('th { background-color: #2980b9; color: white; }');
    newWin.document.write('</style>');
    newWin.document.write('</head><body>');

    // Títulos
    newWin.document.write('<h1>RUBROS REGISTRADOS</h1>');
    newWin.document.write('<h3>Fecha: ' + fechaActual + '</h3>');

    // Agregar la tabla
    newWin.document.write(table.outerHTML);

    newWin.document.write('</body></html>');
    newWin.document.close();
    newWin.focus();
    newWin.print();
    newWin.close();
}

</script>

</body>
</html>
