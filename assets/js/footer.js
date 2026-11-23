/**
 * Footer ambient layer: a faint, slow waveform "floor" (3 layered sine lines on a canvas
 * that CSS tilts with rotateX). Pauses when the footer is off-screen or the tab is hidden.
 * Skipped entirely under prefers-reduced-motion (CSS hides the canvas too).
 *
 * CUSTOMIZE: WAVES (amplitude, frequency, speed, opacity).
 */
const WAVES = [
  { amp: 22, freq: 0.0062, speed: 0.45, alpha: 0.16, width: 1.5 },
  { amp: 15, freq: 0.0094, speed: -0.32, alpha: 0.10, width: 1.25 },
  { amp: 28, freq: 0.0041, speed: 0.24, alpha: 0.07, width: 1 },
];

export function initFooter({ ambient = true } = {}) {
  const footer = document.querySelector('[data-footer]');
  const canvas = footer?.querySelector('[data-footer-wave]');
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!footer || !canvas || !ambient || reduce) return;

  const ctx = canvas.getContext('2d');
  if (!ctx) return;
  const dpr = Math.min(window.devicePixelRatio || 1, 2);
  let w = 0;
  let h = 0;

  const size = () => {
    // offsetWidth/Height ignore the CSS rotateX, so the canvas keeps its layout size.
    w = canvas.offsetWidth;
    h = canvas.offsetHeight;
    canvas.width = Math.round(w * dpr);
    canvas.height = Math.round(h * dpr);
    ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
  };
  new ResizeObserver(size).observe(footer);
  size();

  let running = false;
  let visible = false;
  let last = 0;
  let t = 0;

  const draw = (now) => {
    if (!running) return;
    t += Math.min((now - last) / 1000, 0.05);
    last = now;
    ctx.clearRect(0, 0, w, h);
    const mid = h * 0.55;
    for (const wave of WAVES) {
      ctx.beginPath();
      for (let x = 0; x <= w; x += 6) {
        const env = Math.sin((x / w) * Math.PI); // taper at the edges
        const y = mid + Math.sin(x * wave.freq + t * wave.speed * 2) * wave.amp * env
                      + Math.sin(x * wave.freq * 2.3 - t * wave.speed) * wave.amp * 0.3 * env;
        if (x === 0) ctx.moveTo(x, y); else ctx.lineTo(x, y);
      }
      ctx.strokeStyle = `rgba(45, 212, 191, ${wave.alpha})`;
      ctx.lineWidth = wave.width;
      ctx.stroke();
    }
    requestAnimationFrame(draw);
  };

  const update = () => {
    const should = visible && !document.hidden;
    if (should && !running) {
      running = true;
      last = performance.now();
      requestAnimationFrame(draw);
    } else if (!should) {
      running = false;
    }
  };

  new IntersectionObserver(([entry]) => { visible = entry.isIntersecting; update(); }).observe(footer);
  document.addEventListener('visibilitychange', update);
}
