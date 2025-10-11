<?php
$conexion = new mysqli("localhost", "root", "", "activos_fijos");
if ($conexion->connect_error) {
    die("Error en la conexión: " . $conexion->connect_error);
}

if (!isset($_GET['id'])) {
    die("ID no especificado");
}

$id = (int)$_GET['id'];

// Obtener datos actuales del activo
$stmt = $conexion->prepare("SELECT * FROM registro_activos WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$resultado = $stmt->get_result();

if ($resultado->num_rows === 0) {
    die("Activo no encontrado");
}

$activo = $resultado->fetch_assoc();

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $stmt = $conexion->prepare("UPDATE registro_activos SET item=?, descripcion=?, cantidad=?, unidad=?, situacion=?, fecha_inicial=?, valor_inicial=?, depreciacion_acumulada=?, estado=?, observaciones=? WHERE id=?");
    $stmt->bind_param(
        "isisssddssi",
        $_POST['item'],
        $_POST['descripcion'],
        $_POST['cantidad'],
        $_POST['unidad'],
        $_POST['situacion'],
        $_POST['fecha_inicial'],
        $_POST['valor_inicial'],
        $_POST['depreciacion_acumulada'],
        $_POST['estado'],
        $_POST['observaciones'],
        $id
    );

    if ($stmt->execute()) {
        header("Location: tabla_activos.php");
        exit;
    } else {
        echo "❌ Error al actualizar";
    }
}
?>

<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8" />
<title>Editar Activo</title>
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
  h2 {
    text-align: center;
    color: #fff;
    margin-bottom: 20px;
  }
  form {
    max-width: 480px;
    margin: 0 auto;
    background: white;
    padding: 25px 30px;
    border-radius: 8px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
  }
  form label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    margin-top: 12px;
    color: #34495e;
  }
  form input[type="text"],
  form input[type="number"],
  form input[type="date"] {
    width: 100%;
    padding: 10px 12px;
    border: 1.5px solid #ccc;
    border-radius: 6px;
    font-size: 14px;
    transition: border-color 0.3s ease;
  }
  form input[type="text"]:focus,
  form input[type="number"]:focus,
  form input[type="date"]:focus {
    border-color: #2980b9;
    outline: none;
  }
  button[type="submit"] {
    margin-top: 20px;
    width: 100%;
    background-color: #2980b9;
    color: white;
    padding: 12px 0;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    font-weight: 700;
    transition: background-color 0.3s ease;
  }
  button[type="submit"]:hover {
    background-color: #1c5980;
  }
</style>
</head>
<body>
<canvas id="background"></canvas>
<h2>Editar Activo</h2>
<form method="POST">
  <label>ITEM:</label>
  <input type="number" name="item" value="<?= htmlspecialchars($activo['item']) ?>" required>

  <label>DESCRIPCIÓN:</label>
  <input type="text" name="descripcion" value="<?= htmlspecialchars($activo['descripcion']) ?>" required>

  <label>CANTIDAD:</label>
  <input type="number" name="cantidad" value="<?= htmlspecialchars($activo['cantidad']) ?>" required>

  <label>UNIDAD:</label>
  <input type="text" name="unidad" value="<?= htmlspecialchars($activo['unidad']) ?>" required>

  <label>SITUACIÓN:</label>
  <input type="text" name="situacion" value="<?= htmlspecialchars($activo['situacion']) ?>" required>

  <label>FECHA INICIAL:</label>
  <input type="date" name="fecha_inicial" value="<?= htmlspecialchars($activo['fecha_inicial']) ?>" required>

  <label>VALOR INICIAL:</label>
  <input type="number" step="0.01" name="valor_inicial" value="<?= htmlspecialchars($activo['valor_inicial']) ?>" required>

  <label>DEP. ACUM. INIC.:</label>
  <input type="number" step="0.01" name="depreciacion_acumulada" value="<?= htmlspecialchars($activo['depreciacion_acumulada']) ?>">

  <label>ESTADO:</label>
  <input type="text" name="estado" value="<?= htmlspecialchars($activo['estado']) ?>" required>

  <label>OBSERVACIONES:</label>
  <input type="text" name="observaciones" value="<?= htmlspecialchars($activo['observaciones']) ?>">

  <button type="submit">Guardar Cambios</button>
</form>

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
</body>
</html>
