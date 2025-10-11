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

const loginForm = document.getElementById('login-form');
const mensajeError = document.getElementById('mensaje-error');
const mostrarRecuperar = document.getElementById('mostrar-recuperar');
const formRecuperar = document.getElementById('form-recuperar');
const mensajeRecuperacion = document.getElementById('mensaje-recuperacion');
const btnCancelar = document.getElementById('btn-cancelar');



mostrarRecuperar.addEventListener('click', () => {
  loginForm.style.display = 'none';
  mostrarRecuperar.style.display = 'none';
  formRecuperar.style.display = 'block';
  mensajeError.textContent = '';
  mensajeRecuperacion.textContent = '';
  formRecuperar.reset && formRecuperar.reset();
});

btnCancelar.addEventListener('click', () => {
  formRecuperar.style.display = 'none';
  loginForm.style.display = 'block';
  mostrarRecuperar.style.display = 'block';
  mensajeRecuperacion.textContent = '';
});

formRecuperar.addEventListener('submit', function(e){
  e.preventDefault();
  const email = document.getElementById('email-recuperar').value.trim();
  if(email === ''){
    mensajeRecuperacion.textContent = 'Por favor ingresa un correo válido.';
    mensajeRecuperacion.style.color = '#ff5555';
    return;
  }
  mensajeRecuperacion.style.color = '#81c2ff';
  mensajeRecuperacion.textContent = 'Si el correo existe, recibirás un email para recuperar tu contraseña.';
  setTimeout(() => {
    formRecuperar.style.display = 'none';
    loginForm.style.display = 'block';
    mostrarRecuperar.style.display = 'block';
    mensajeRecuperacion.textContent = '';
  }, 4000);
});



document.getElementById("mostrar-recuperar").addEventListener("click", function () {
  document.getElementById("form-recuperar").style.display = "block";
});

document.getElementById("btn-cancelar").addEventListener("click", function () {
  document.getElementById("form-recuperar").style.display = "none";
});
