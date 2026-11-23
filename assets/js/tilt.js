/**
 * CSS 3D tilt for [data-tilt] cards.
 * Writes --rx / --ry (rotation, max 6°), --mx / --my (glare position) and --glare.
 * The transform itself lives in CSS (.tilt), so disabling JS leaves flat cards.
 * Skipped for reduced motion and coarse (touch) pointers.
 */
const MAX = 6; // degrees — CUSTOMIZE tilt strength

export function initTilt(root = document) {
  const fine = window.matchMedia('(hover: hover) and (pointer: fine)').matches;
  const reduce = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (!fine || reduce) return;

  root.querySelectorAll('[data-tilt]').forEach((el) => {
    let raf = 0;
    let rect = null;

    const onEnter = () => {
      rect = el.getBoundingClientRect();
      el.classList.add('is-tilting');
      el.style.setProperty('--glare', '1');
    };

    const onMove = (event) => {
      if (!rect) rect = el.getBoundingClientRect();
      const x = (event.clientX - rect.left) / rect.width;   // 0 → 1
      const y = (event.clientY - rect.top) / rect.height;   // 0 → 1
      cancelAnimationFrame(raf);
      raf = requestAnimationFrame(() => {
        el.style.setProperty('--ry', `${((x - 0.5) * 2 * MAX).toFixed(2)}deg`);
        el.style.setProperty('--rx', `${((0.5 - y) * 2 * MAX).toFixed(2)}deg`);
        el.style.setProperty('--mx', `${(x * 100).toFixed(1)}%`);
        el.style.setProperty('--my', `${(y * 100).toFixed(1)}%`);
      });
    };

    const onLeave = () => {
      cancelAnimationFrame(raf);
      rect = null;
      el.classList.remove('is-tilting');
      el.style.setProperty('--rx', '0deg');
      el.style.setProperty('--ry', '0deg');
      el.style.setProperty('--glare', '0');
    };

    el.addEventListener('pointerenter', onEnter);
    el.addEventListener('pointermove', onMove);
    el.addEventListener('pointerleave', onLeave);
  });
}
