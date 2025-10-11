// atomos.js
// Crea un canvas con animación simple de "átomos"

const canvas = document.createElement('canvas');
document.body.appendChild(canvas);
canvas.style.position = 'fixed';
canvas.style.top = 0;
canvas.style.left = 0;
canvas.style.width = '100vw';
canvas.style.height = '100vh';
canvas.style.zIndex = '-1';  // detrás de todo
canvas.style.background = '#000'; // fondo negro

const ctx = canvas.getContext('2d');

let width, height;
function resize() {
  width = canvas.width = window.innerWidth;
  height = canvas.height = window.innerHeight;
}
resize();
window.addEventListener('resize', resize);

class Atom {
  constructor() {
    this.x = Math.random() * width;
    this.y = Math.random() * height;
    this.radius = 10 + Math.random() * 15;
    this.angle = Math.random() * 2 * Math.PI;
    this.speed = 0.01 + Math.random() * 0.02;
    this.orbitRadius = 30 + Math.random() * 50;
  }
  
  update() {
    this.angle += this.speed;
    this.xCenter = this.x;
    this.yCenter = this.y;
  }
  
  draw(ctx) {
    // órbita
    ctx.beginPath();
    ctx.strokeStyle = 'rgba(255, 255, 255, 0.2)';
    ctx.arc(this.x, this.y, this.orbitRadius, 0, 2 * Math.PI);
    ctx.stroke();

    // electrón que gira
    const ex = this.x + this.orbitRadius * Math.cos(this.angle);
    const ey = this.y + this.orbitRadius * Math.sin(this.angle);
    
    ctx.beginPath();
    ctx.fillStyle = 'cyan';
    ctx.arc(ex, ey, 5, 0, 2 * Math.PI);
    ctx.fill();

    // núcleo
    ctx.beginPath();
    ctx.fillStyle = 'white';
    ctx.arc(this.x, this.y, this.radius, 0, 2 * Math.PI);
    ctx.fill();
  }
}

const atoms = [];
for(let i = 0; i < 7; i++) {
  atoms.push(new Atom());
}

function animate() {
  ctx.clearRect(0, 0, width, height);
  atoms.forEach(atom => {
    atom.update();
    atom.draw(ctx);
  });
  requestAnimationFrame(animate);
}

animate();
