/**
 * Rotating line ([data-rotator]) — used for the hero messages.
 * 3D flip-up between lines; a simple crossfade under reduced motion.
 * Pauses on hover/focus and when the tab is hidden. Announced via aria-live="polite".
 * Lines come from a <template data-rotator-lines> holding a JSON array.
 */
export function initRotators({ reduce = false } = {}) {
  document.querySelectorAll('[data-rotator]').forEach((root) => {
    const text = root.querySelector('[data-rotator-text]');
    const tpl = root.querySelector('[data-rotator-lines]');
    if (!text || !tpl) return;

    let lines;
    try { lines = JSON.parse(tpl.content.textContent || '[]'); } catch { return; }
    if (!Array.isArray(lines) || lines.length < 2) return;

    const interval = Number(root.dataset.interval) || 3500;
    const outMs = reduce ? 300 : 420;
    let index = 0;
    let paused = false;
    let timer = 0;

    const swap = () => {
      if (paused) return;
      index = (index + 1) % lines.length;
      text.classList.remove('is-in');
      text.classList.add(reduce ? 'is-fade-out' : 'is-out');
      setTimeout(() => {
        text.textContent = lines[index];
        text.classList.remove('is-out', 'is-fade-out');
        void text.offsetWidth; // restart the animation
        text.classList.add(reduce ? 'is-fade-in' : 'is-in');
      }, outMs);
    };

    const start = () => { clearInterval(timer); timer = setInterval(swap, interval); };
    const setPaused = (value) => { paused = value; root.classList.toggle('is-paused', value); };

    root.addEventListener('pointerenter', () => setPaused(true));
    root.addEventListener('pointerleave', () => setPaused(false));
    root.addEventListener('focusin', () => setPaused(true));
    root.addEventListener('focusout', () => setPaused(false));
    document.addEventListener('visibilitychange', () => (document.hidden ? clearInterval(timer) : start()));
    start();
  });
}
