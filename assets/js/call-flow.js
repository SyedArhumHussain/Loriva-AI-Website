/**
 * "How a Loriva AI call works" — signature interactive section.
 *
 * Without JS:          static ordered list of step cards (vertical timeline).
 * Mobile/tablet:       vertical timeline whose connector line draws on scroll (no pinning).
 * Desktop (≥1024px):   section pins; 7 glass cards travel along a curved 3D path
 *                      (translateZ / rotateY from scroll progress), the active card comes
 *                      forward, a teal waveform draws itself, "Step n / 7" updates.
 * Reduced motion:      static timeline, nothing pinned or animated.
 * Keyboard:            tabbing to a card scrolls the track to that step.
 *
 * CUSTOMIZE: SPREAD / DEPTH / ANGLE below to change the 3D path.
 */
const SPREAD = 310;  // px between cards on the x axis
const DEPTH = 210;   // px pushed back per step away from active
const ANGLE = 24;    // deg rotateY per step away from active
const LIFT = 10;     // px vertical curve per step²

export function initCallFlow() {
  const flows = document.querySelectorAll('[data-call-flow]');
  if (!flows.length) return;

  const { gsap, ScrollTrigger } = window;
  if (!gsap || !ScrollTrigger) return; // static list remains
  gsap.registerPlugin(ScrollTrigger);

  flows.forEach((flow) => {
    const section = flow.closest('section') || flow;
    const items = [...flow.querySelectorAll('.flow__item')];
    const cards = items.map((item) => item.querySelector('.flow__card'));
    const n = items.length;
    const wave = flow.querySelector('.flow__wave-line');
    const current = flow.querySelector('[data-flow-current]');
    const bar = flow.querySelector('[data-flow-bar]');
    const list = flow.querySelector('.flow__list');

    const mm = gsap.matchMedia();

    // ---------- Desktop 3D track ----------
    mm.add('(min-width: 1024px) and (prefers-reduced-motion: no-preference)', () => {
      flow.classList.add('flow--3d');
      section.classList.add('is-pinned-flow');
      const waveLen = wave ? wave.getTotalLength() : 0;
      if (wave) {
        wave.style.strokeDasharray = `${waveLen}`;
        wave.style.strokeDashoffset = `${waveLen}`;
      }
      let activeIndex = -1;

      const render = (progress) => {
        const a = progress * (n - 1);
        items.forEach((item, i) => {
          const d = i - a;
          const ad = Math.abs(d);
          const x = d * SPREAD;
          const y = ad * ad * LIFT;
          const z = -ad * DEPTH;
          const ry = Math.max(-60, Math.min(60, -d * ANGLE));
          const s = ad < 0.5 ? 1.05 - ad * 0.1 : Math.max(0.85, 1 - ad * 0.05);
          item.style.transform = `translate3d(${x}px, ${y}px, ${z}px) rotateY(${ry}deg) scale(${s})`;
          item.style.opacity = String(Math.max(0, 1 - ad * 0.3));
          item.style.zIndex = String(100 - Math.round(ad * 10));
          item.style.visibility = ad > 3.4 ? 'hidden' : 'visible';
        });
        const idx = Math.round(a);
        if (idx !== activeIndex) {
          activeIndex = idx;
          items.forEach((item, i) => item.classList.toggle('is-active', i === idx));
          if (current) current.textContent = String(idx + 1);
        }
        if (bar) bar.style.transform = `scaleX(${progress})`;
        if (wave) wave.style.strokeDashoffset = `${waveLen * (1 - progress)}`;
      };

      const st = ScrollTrigger.create({
        trigger: section,
        start: 'top top+=56',
        end: () => `+=${window.innerHeight * 0.55 * n}`,
        pin: true,
        scrub: 0.6,
        anticipatePin: 1,
        invalidateOnRefresh: true,
        onUpdate: (self) => render(self.progress),
        onToggle: (self) => window.dispatchEvent(new CustomEvent('loriva:orb-energy', { detail: { level: self.isActive ? 1 : 0 } })),
      });
      render(st.progress);

      // Keyboard: focusing a card scrolls the pinned track to that step.
      const onFocus = (event) => {
        const i = cards.indexOf(event.target);
        if (i < 0) return;
        const top = st.start + (st.end - st.start) * (i / (n - 1));
        window.scrollTo({ top, behavior: 'auto' });
      };
      flow.addEventListener('focusin', onFocus);

      return () => {
        flow.removeEventListener('focusin', onFocus);
        flow.classList.remove('flow--3d');
        section.classList.remove('is-pinned-flow');
        items.forEach((item) => {
          item.removeAttribute('style');
          item.classList.remove('is-active');
        });
        if (wave) wave.removeAttribute('style');
      };
    });

    // ---------- Mobile / tablet timeline: draw connector on scroll ----------
    mm.add('(max-width: 1023px) and (prefers-reduced-motion: no-preference)', () => {
      list.style.setProperty('--flow-draw', '0');
      const st = ScrollTrigger.create({
        trigger: list,
        start: 'top 75%',
        end: 'bottom 60%',
        scrub: 0.4,
        onUpdate: (self) => list.style.setProperty('--flow-draw', self.progress.toFixed(3)),
      });
      const tweens = items.map((item) => gsap.from(item, {
        opacity: 0, y: 24, duration: 0.7, ease: 'power3.out',
        scrollTrigger: { trigger: item, start: 'top 88%', once: true },
      }));
      return () => {
        st.kill();
        tweens.forEach((t) => t.scrollTrigger?.kill());
        list.style.removeProperty('--flow-draw');
      };
    });
  });
}
