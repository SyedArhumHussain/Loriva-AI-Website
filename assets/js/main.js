/**
 * Loriva AI — main entry (ES module).
 *
 * Every feature here is progressive: the HTML is complete and usable without JS,
 * and every animation is skipped under prefers-reduced-motion.
 *
 * To disable ALL 3D effects site-wide, set DISABLE_3D = true (see README).
 */
import { initTilt } from './tilt.js';
import { initCallFlow } from './call-flow.js';
import { initFooter } from './footer.js';
import { initRotators } from './rotator.js';
import { initLeadModal } from './lead-modal.js';
import { bindAjaxForm } from './forms.js';

const DISABLE_3D = false; // CUSTOMIZE: true = no orb, tilt, 3D call-flow, coverflow, footer ambient

const doc = document.documentElement;
doc.classList.remove('no-js');
doc.classList.add('js');

const reduce = DISABLE_3D || window.matchMedia('(prefers-reduced-motion: reduce)').matches;
const { gsap, ScrollTrigger } = window;
const hasGsap = Boolean(gsap && ScrollTrigger);
if (hasGsap) gsap.registerPlugin(ScrollTrigger);

const $ = (sel, ctx = document) => ctx.querySelector(sel);
const $$ = (sel, ctx = document) => [...ctx.querySelectorAll(sel)];

/* -------------------------------------------------------------- header */
function initHeader() {
  const header = $('[data-header]');
  if (!header) return;
  const update = () => header.classList.toggle('is-scrolled', window.scrollY > 8);
  update();
  window.addEventListener('scroll', update, { passive: true });
}

/* -------------------------------------------------------------- mobile menu */
function initMenu() {
  const sheet = $('[data-menu]');
  const openBtn = $('[data-menu-open]');
  const closeBtn = $('[data-menu-close]');
  if (!sheet || !openBtn) return;

  const focusables = () => $$('a[href], button:not([disabled])', sheet);

  const onKey = (e) => {
    if (e.key === 'Escape') { close(); return; }
    if (e.key !== 'Tab') return;
    const items = focusables();
    const first = items[0];
    const last = items[items.length - 1];
    if (e.shiftKey && document.activeElement === first) { e.preventDefault(); last.focus(); }
    else if (!e.shiftKey && document.activeElement === last) { e.preventDefault(); first.focus(); }
  };

  function open() {
    sheet.hidden = false;
    openBtn.setAttribute('aria-expanded', 'true');
    document.body.style.overflow = 'hidden';
    document.addEventListener('keydown', onKey);
    if (hasGsap && !reduce) {
      gsap.fromTo(sheet, { opacity: 0 }, { opacity: 1, duration: 0.3, ease: 'power3.out' });
      gsap.fromTo($$('.sheet__links li, .sheet__actions', sheet), { y: 16, opacity: 0 },
        { y: 0, opacity: 1, duration: 0.5, stagger: 0.05, ease: 'power3.out', delay: 0.05 });
    }
    (closeBtn || focusables()[0])?.focus();
  }

  function close() {
    if (sheet.hidden) return;
    sheet.hidden = true;
    openBtn.setAttribute('aria-expanded', 'false');
    document.body.style.overflow = '';
    document.removeEventListener('keydown', onKey);
    openBtn.focus();
  }

  openBtn.addEventListener('click', open);
  closeBtn?.addEventListener('click', close);
  $$('a', sheet).forEach((a) => a.addEventListener('click', () => {
    sheet.hidden = true;
    document.body.style.overflow = '';
    document.removeEventListener('keydown', onKey);
    openBtn.setAttribute('aria-expanded', 'false');
  }));
  window.matchMedia('(min-width: 1080px)').addEventListener('change', (e) => { if (e.matches) close(); });
}

/* -------------------------------------------------------------- scroll reveal */
function initReveal() {
  if (!hasGsap || reduce) return;

  // Single elements fade up 24px.
  ScrollTrigger.batch('[data-reveal]', {
    start: 'top 88%',
    once: true,
    onEnter: (els) => gsap.from(els, {
      y: 24, opacity: 0, duration: 0.8, ease: 'power3.out', stagger: 0.08,
      clearProps: 'transform,opacity', // hand transform back to CSS (tilt)
    }),
  });

  // Groups stagger their direct children.
  $$('[data-reveal-group]').forEach((group) => {
    gsap.from(group.children, {
      y: 24, opacity: 0, duration: 0.8, ease: 'power3.out', stagger: 0.08,
      clearProps: 'transform,opacity',
      scrollTrigger: { trigger: group, start: 'top 85%', once: true },
    });
  });
}

/* -------------------------------------------------------------- count-up */
function initCountUp() {
  const els = $$('[data-count]');
  if (!els.length || reduce) return;
  const io = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      io.unobserve(entry.target);
      const el = entry.target;
      const end = parseFloat(el.dataset.count);
      const decimals = (el.dataset.count.split('.')[1] || '').length;
      const { prefix = '', suffix = '' } = el.dataset;
      const t0 = performance.now();
      const dur = 1400;
      const step = (now) => {
        const p = Math.min((now - t0) / dur, 1);
        const eased = 1 - Math.pow(1 - p, 3);
        const num = (end * eased).toLocaleString('en-US', {
          minimumFractionDigits: decimals,
          maximumFractionDigits: decimals,
          useGrouping: el.dataset.group === '1',
        });
        el.textContent = `${prefix}${num}${suffix}`;
        if (p < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    });
  }, { threshold: 0.6 });
  els.forEach((el) => io.observe(el));
}

/* -------------------------------------------------------------- hero chips */
function initChips() {
  const layer = $('[data-chips]');
  if (!layer || reduce) return;
  const chips = $$('.chip', layer);
  layer.classList.add('is-sequenced');

  // Conversation sequence, loops every 8s.
  const timeline = [[0, 400], [1, 2000], [2, 3600]];
  const cycle = () => {
    timeline.forEach(([i, at]) => setTimeout(() => chips[i]?.classList.add('is-on'), at));
    setTimeout(() => chips.forEach((c) => c.classList.remove('is-on')), 7300);
  };
  cycle();
  setInterval(() => { if (!document.hidden) cycle(); }, 8000);

  // Slow parallax drift: pointer + scroll.
  if (hasGsap) {
    const qx = gsap.quickTo(layer, 'x', { duration: 1.2, ease: 'power3.out' });
    const qy = gsap.quickTo(layer, 'y', { duration: 1.2, ease: 'power3.out' });
    window.addEventListener('pointermove', (e) => {
      qx(((e.clientX / window.innerWidth) - 0.5) * -18);
      qy(((e.clientY / window.innerHeight) - 0.5) * -12);
    }, { passive: true });
    gsap.to($$('.chip', layer), {
      yPercent: (i) => [-40, -80, -20][i] ?? -30,
      ease: 'none',
      scrollTrigger: { trigger: layer, start: 'top top', end: 'bottom top', scrub: true },
    });
  }
}

/* -------------------------------------------------------------- 3D orb (lazy) */
function canUseWebGL() {
  try {
    const c = document.createElement('canvas');
    return Boolean(window.WebGLRenderingContext && (c.getContext('webgl2') || c.getContext('webgl')));
  } catch { return false; }
}

function isLowPower() {
  const nav = navigator;
  return Boolean(nav.connection?.saveData)
    || (nav.hardwareConcurrency && nav.hardwareConcurrency <= 2)
    || (nav.deviceMemory && nav.deviceMemory <= 2);
}

function initOrb() {
  const stage = $('[data-orb]');
  if (!stage || reduce || !canUseWebGL() || isLowPower()) return; // static poster stays
  const { orbSrc, threeSrc } = document.body.dataset;
  const io = new IntersectionObserver(([entry]) => {
    if (!entry.isIntersecting) return;
    io.disconnect();
    import(orbSrc)
      .then((m) => m.initOrb(stage, threeSrc))
      .then(() => {
        if (stage.dataset.orbEnergy) {
          window.dispatchEvent(new CustomEvent('loriva:orb-energy', { detail: { level: Number(stage.dataset.orbEnergy) } }));
        }
      })
      .catch(() => { /* network / WebGL failure: poster remains */ });
  }, { rootMargin: '200px' });
  io.observe(stage);
}

function initOrbEnergy() {
  const fire = (level) => window.dispatchEvent(new CustomEvent('loriva:orb-energy', { detail: { level } }));
  $$('[data-orb-trigger]').forEach((el) => {
    el.addEventListener('pointerenter', () => fire(1));
    el.addEventListener('pointerleave', () => fire(0));
    el.addEventListener('focus', () => fire(1));
    el.addEventListener('blur', () => fire(0));
  });
}

/* -------------------------------------------------------------- escalation diagram */
function initDecision() {
  const figs = $$('[data-decision]');
  if (!figs.length || !hasGsap || reduce) return;

  figs.forEach((fig) => {
    const [stem, a, b] = $$('.decision__path', fig);
    const pulse = $('.decision__pulse', fig);
    const paths = [stem, a, b];
    paths.forEach((p) => {
      const len = p.getTotalLength();
      p.style.strokeDasharray = `${len}`;
      p.style.strokeDashoffset = `${len}`;
    });

    const tl = gsap.timeline({ scrollTrigger: { trigger: fig, start: 'top 75%', once: true } });
    tl.from($$('.decision__node', fig), { opacity: 0, y: 12, duration: 0.6, stagger: 0.12, ease: 'power3.out' })
      .to(stem, { strokeDashoffset: 0, duration: 0.6, ease: 'power3.out' }, 0.2)
      .to([a, b], { strokeDashoffset: 0, duration: 0.9, ease: 'power3.out', stagger: 0.15 }, 0.7)
      .add(() => { b.style.strokeDasharray = '5 6'; b.style.strokeDashoffset = '0'; travel(); });

    // A calm teal pulse travels: intent → question → (routine | hand-off), alternating.
    let route = 0;
    function travel() {
      const target = route++ % 2 === 0 ? a : b;
      const legs = [stem, target];
      const proxy = { t: 0 };
      const total = legs.reduce((s, p) => s + p.getTotalLength(), 0);
      gsap.timeline({ onComplete: () => gsap.delayedCall(0.6, travel) })
        .to(pulse, { opacity: 1, duration: 0.3 })
        .to(proxy, {
          t: 1, duration: 2.4, ease: 'power1.inOut',
          onUpdate: () => {
            let d = proxy.t * total;
            const leg = d <= legs[0].getTotalLength() ? legs[0] : legs[1];
            if (leg === legs[1]) d -= legs[0].getTotalLength();
            const pt = leg.getPointAtLength(d);
            pulse.setAttribute('cx', pt.x);
            pulse.setAttribute('cy', pt.y);
          },
        }, '<')
        .to(pulse, { opacity: 0, duration: 0.4 });
    }
  });
}

/* -------------------------------------------------------------- testimonial coverflow */
function initCarousel() {
  $$('[data-carousel]').forEach((carousel) => {
    const track = $('.carousel__track', carousel);
    const slides = $$('.carousel__slide', carousel);
    const prev = $('[data-prev]', carousel);
    const next = $('[data-next]', carousel);
    const dotsWrap = $('.carousel__dots', carousel);
    const status = $('[data-carousel-status]', carousel);
    const n = slides.length;
    if (n < 2 || reduce) return; // native scroll-snap list remains

    carousel.classList.add('is-3d');
    let current = 0;

    const dots = slides.map((_, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.className = 'carousel__dot';
      b.setAttribute('aria-label', `Show testimonial ${i + 1} of ${n}`);
      b.addEventListener('click', () => go(i));
      dotsWrap.appendChild(b);
      return b;
    });

    const setHeight = () => {
      const h = Math.max(...slides.map((s) => s.firstElementChild.offsetHeight));
      track.style.setProperty('--carousel-h', `${h + 8}px`);
    };

    function render() {
      slides.forEach((slide, i) => {
        let d = i - current;
        if (d > n / 2) d -= n;
        if (d < -n / 2) d += n;
        const ad = Math.abs(d);
        slide.style.transform = `translateX(${d * 58}%) translateZ(${-ad * 200}px) rotateY(${-d * 32}deg)`;
        slide.style.opacity = ad > 1 ? '0' : ad === 1 ? '.55' : '1';
        slide.style.zIndex = String(10 - ad);
        slide.style.pointerEvents = ad > 1 ? 'none' : '';
        const isCurrent = d === 0;
        slide.classList.toggle('is-current', isCurrent);
        slide.setAttribute('aria-hidden', String(!isCurrent));
        slide.inert = !isCurrent;
      });
      dots.forEach((d, i) => d.setAttribute('aria-current', String(i === current)));
      if (status) status.textContent = `Testimonial ${current + 1} of ${n}`;
    }

    function go(i) {
      current = (i + n) % n;
      render();
    }

    prev?.addEventListener('click', () => go(current - 1));
    next?.addEventListener('click', () => go(current + 1));
    slides.forEach((slide, i) => slide.addEventListener('click', () => { if (i !== current) go(i); }));
    carousel.addEventListener('keydown', (e) => {
      if (e.key === 'ArrowLeft') { e.preventDefault(); go(current - 1); }
      if (e.key === 'ArrowRight') { e.preventDefault(); go(current + 1); }
    });

    // Swipe
    let startX = null;
    track.addEventListener('pointerdown', (e) => { startX = e.clientX; });
    track.addEventListener('pointerup', (e) => {
      if (startX === null) return;
      const dx = e.clientX - startX;
      if (Math.abs(dx) > 40) go(current + (dx < 0 ? 1 : -1));
      startX = null;
    });

    new ResizeObserver(setHeight).observe(carousel);
    setHeight();
    render();
  });
}

/* -------------------------------------------------------------- sample call dialog */
function initSampleDialog() {
  const dialog = $('[data-sample-dialog]');
  if (!dialog || typeof dialog.showModal !== 'function') return;
  const audio = $('[data-audio]', dialog);
  const player = $('[data-player]', dialog);
  const playBtn = $('[data-play]', dialog);
  const seek = $('[data-seek]', dialog);
  const note = $('[data-audio-note]', dialog);
  const cur = $('[data-time-current]', dialog);
  const tot = $('[data-time-total]', dialog);
  const fmt = (s) => (Number.isFinite(s) ? `${Math.floor(s / 60)}:${String(Math.floor(s % 60)).padStart(2, '0')}` : '0:00');

  $$('[data-open-sample]').forEach((btn) => btn.addEventListener('click', (e) => {
    e.preventDefault();
    dialog.showModal();
  }));
  $('[data-sample-close]', dialog)?.addEventListener('click', () => dialog.close());
  dialog.addEventListener('click', (e) => { if (e.target === dialog) dialog.close(); }); // backdrop
  dialog.addEventListener('close', () => audio?.pause());

  if (!audio || !playBtn) return;
  const unavailable = () => {
    note.hidden = false;
    playBtn.disabled = true;
    seek.disabled = true;
    player.classList.remove('is-playing');
  };
  audio.addEventListener('error', unavailable);
  playBtn.addEventListener('click', () => {
    if (audio.paused) audio.play().catch(unavailable);
    else audio.pause();
  });
  audio.addEventListener('play', () => { player.classList.add('is-playing'); playBtn.setAttribute('aria-label', 'Pause sample call'); });
  audio.addEventListener('pause', () => { player.classList.remove('is-playing'); playBtn.setAttribute('aria-label', 'Play sample call'); });
  audio.addEventListener('loadedmetadata', () => { tot.textContent = fmt(audio.duration); });
  audio.addEventListener('timeupdate', () => {
    cur.textContent = fmt(audio.currentTime);
    if (audio.duration) seek.value = String((audio.currentTime / audio.duration) * 100);
  });
  seek.addEventListener('input', () => {
    if (audio.duration) audio.currentTime = (Number(seek.value) / 100) * audio.duration;
  });
}

/* -------------------------------------------------------------- demo form (fetch submit) */
function initDemoForm() {
  const form = document.querySelector('[data-demo-form]');
  if (!form) return;
  const ui = bindAjaxForm(form, {
    onSuccess: (data) => {
      form.reset();
      ui.showStatus('success', data.message);
    },
  });
}

/* -------------------------------------------------------------- boot */
initHeader();
initMenu();
if (!DISABLE_3D) initTilt();
initReveal();
initCountUp();
initChips();
if (!DISABLE_3D) initOrb();
initOrbEnergy();
if (!DISABLE_3D) initCallFlow();
initDecision();
initCarousel();
initSampleDialog();
initDemoForm();
initRotators({ reduce });
initLeadModal();
initFooter({ ambient: !DISABLE_3D }); // faint waveform floor only with 3D on
