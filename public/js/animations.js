const cards = document.querySelectorAll('.floating-card');
const hero = document.querySelector('.hero');

const cardConfig = [
  { el: cards[0], floatOffset: 0,    depth: 1.2 },
  { el: cards[1], floatOffset: 1000, depth: 0.9 },
  { el: cards[2], floatOffset: 1500, depth: 1.1 },
  { el: cards[3], floatOffset: 500,  depth: 0.8 },
];

let mx = 0, my = 0, lx = 0, ly = 0;

hero.addEventListener('mousemove', e => {
  const r = hero.getBoundingClientRect();
  mx = (e.clientX - r.left) / r.width - 0.5;
  my = (e.clientY - r.top) / r.height - 0.5;
});

hero.addEventListener('mouseleave', () => {
  mx = 0; my = 0;
});

function lerp(a, b, t) { return a + (b - a) * t; }

// Ambil base rotation dari CSS masing-masing card
const baseRotations = [-8, 8, 6, -6];

function tick() {
  lx = lerp(lx, mx, 0.06);
  ly = lerp(ly, my, 0.06);
  const t = Date.now();

  cardConfig.forEach((c, i) => {
    const float = Math.sin((t + c.floatOffset) / 2200) * 12;
    const tiltX = ly * 20 * c.depth;
    const tiltY = lx * 16 * c.depth;

    c.el.style.transform = `
      rotate(${baseRotations[i]}deg)
      translateY(${float}px)
      perspective(600px)
      rotateX(${-tiltX}deg)
      rotateY(${tiltY}deg)
    `;

    c.el.style.boxShadow = `
      ${-tiltY * 2}px ${float * 0.5 + 10}px ${25 + Math.abs(tiltX)}px rgba(0,0,0,.5)
    `;
  });

  requestAnimationFrame(tick);
}

tick();