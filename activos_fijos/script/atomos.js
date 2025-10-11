// ==== ANIMACIÓN DE PARTÍCULAS ====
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
    if(this.x < 0 || this.x > width) this.vx *= -1;
    if(this.y < 0 || this.y > height) this.vy *= -1;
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
  for(let i = 0; i < count; i++) {
    particles.push(new Particle());
  }
}

function connectParticles() {
  for(let i = 0; i < particles.length; i++) {
    for(let j = i + 1; j < particles.length; j++) {
      let dx = particles[i].x - particles[j].x;
      let dy = particles[i].y - particles[j].y;
      let dist = Math.sqrt(dx*dx + dy*dy);
      if(dist < maxDistance){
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


// ==== CONTROL DE FORMULARIO DE RECUPERACIÓN ====
const loginForm = document.getElementById('login-form');
const mostrarRecuperar = document.getElementById('mostrar-recuperar');
const formRecuperar = document.getElementById('form-recuperar');
const mensajeRecuperacion = document.getElementById('mensaje-recuperacion');
const btnCancelar = document.getElementById('btn-cancelar');

if(mostrarRecuperar) {
  mostrarRecuperar.addEventListener('click', () => {
    loginForm.style.display = 'none';
    mostrarRecuperar.style.display = 'none';
    formRecuperar.style.display = 'block';
    mensajeRecuperacion.textContent = '';
  });
}

if(btnCancelar) {
  btnCancelar.addEventListener('click', () => {
    formRecuperar.style.display = 'none';
    loginForm.style.display = 'block';
    mostrarRecuperar.style.display = 'block';
  });
}
