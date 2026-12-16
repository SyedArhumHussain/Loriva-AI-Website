/**
 * "How a Loriva AI call works" — call-flow section.
 *
 * The layout is pure CSS: a vertical timeline below 1024px, a 4-column grid above it.
 * This file only adds gentle motion on top:
 * Mobile/tablet:   the timeline's connector line draws on scroll and cards fade up.
 * Desktop:         cards fade up once, in a short stagger, when the grid scrolls into view.
 * Reduced motion:  nothing animates.
 */
export function initCallFlow() {
  const flows = document.querySelectorAll('[data-call-flow]');
  if (!flows.length) return;

  const { gsap, ScrollTrigger } = window;
  if (!gsap || !ScrollTrigger) return; // static layout remains
  gsap.registerPlugin(ScrollTrigger);

  flows.forEach((flow) => {
    const items = [...flow.querySelectorAll('.flow__item')];
    const list = flow.querySelector('.flow__list');
    const mm = gsap.matchMedia();

    // ---------- Desktop grid: one staggered fade-up ----------
    mm.add('(min-width: 1024px) and (prefers-reduced-motion: no-preference)', () => {
      const tween = gsap.from(items, {
        opacity: 0, y: 24, duration: 0.6, ease: 'power3.out', stagger: 0.08,
        clearProps: 'opacity,transform',
        scrollTrigger: { trigger: list, start: 'top 80%', once: true },
      });
      return () => tween.scrollTrigger?.kill();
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
        opacity: 0, y: 24, duration: 0.7, ease: 'power3.out', clearProps: 'opacity,transform',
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
