/**
 * "Let's talk" pop-up (includes/lead-modal.php).
 *
 * - Opens once per visit after a short delay (sessionStorage), and whenever a link to
 *   /book-demo is clicked (except on that page). Esc, the close button or a click on the
 *   backdrop closes it. Native <dialog> keeps focus inside while open.
 * - Fetches a CSRF token from handlers/session.php on first open.
 * - Month calendar + 30-minute time slots in the visitor's local time zone. Weekends
 *   and past times are disabled. The pick is sent as an ISO time with offset + IANA zone.
 */
import { bindAjaxForm } from './forms.js';

const SEEN_KEY = 'loriva_lead_seen';
const pad = (n) => String(n).padStart(2, '0');

function storage(action, value) {
  try {
    if (action === 'get') return window.sessionStorage.getItem(SEEN_KEY);
    window.sessionStorage.setItem(SEEN_KEY, value);
  } catch { /* private mode etc. */ }
  return null;
}

export function initLeadModal() {
  const dialog = document.querySelector('[data-lead]');
  if (!dialog || typeof dialog.showModal !== 'function') return;

  const form = dialog.querySelector('[data-lead-form]');
  const csrf = dialog.querySelector('[data-lead-csrf]');
  const slotInput = dialog.querySelector('[data-lead-slot]');
  const tzInput = dialog.querySelector('[data-lead-tz]');
  const picked = dialog.querySelector('[data-lead-picked]');
  const pickedText = dialog.querySelector('[data-lead-picked-text]');
  const submitLabel = dialog.querySelector('[data-lead-submit-label]');
  const done = dialog.querySelector('[data-lead-done]');
  const doneText = dialog.querySelector('[data-lead-done-text]');

  const tz = Intl.DateTimeFormat().resolvedOptions().timeZone || '';
  tzInput.value = tz;
  const tzLabel = dialog.querySelector('[data-lead-tz-label]');
  if (tz && tzLabel) tzLabel.textContent = tz.replace(/_/g, ' ');

  /* ---------------- open / close ---------------- */
  let tokenLoaded = false;
  const loadToken = async () => {
    if (tokenLoaded) return;
    try {
      const res = await fetch(dialog.dataset.sessionUrl, { credentials: 'same-origin', headers: { Accept: 'application/json' } });
      const data = await res.json();
      if (data.csrf) { csrf.value = data.csrf; tokenLoaded = true; }
    } catch { /* the handler will answer with a friendly error */ }
  };

  const setIntent = (intent) => {
    const radio = form.querySelector(`input[name="intent"][value="${intent}"]`);
    if (radio) radio.checked = true;
  };

  const open = (intent) => {
    if (dialog.open) return;
    if (document.querySelector('dialog[open]')) return; // never stack on another dialog
    storage('set', '1');
    if (intent) setIntent(intent);
    loadToken();
    dialog.showModal();
    dialog.querySelector('#lead-name')?.focus({ preventScroll: true });
  };

  const close = () => dialog.close();

  dialog.querySelectorAll('[data-lead-close]').forEach((b) => b.addEventListener('click', close));
  dialog.addEventListener('click', (e) => { if (e.target === dialog) close(); });
  dialog.addEventListener('close', () => {
    if (!done.hidden) { // reset after a successful send
      done.hidden = true;
      form.hidden = false;
      form.reset();
      clearSlot();
    }
  });

  // "Book a Demo" links open the pop-up instead of navigating (page still works without JS).
  const onDemoPage = document.body.dataset.page === 'book-demo';
  if (!onDemoPage) {
    document.addEventListener('click', (e) => {
      const link = e.target.closest('a[href]');
      if (!link || dialog.contains(link) || e.metaKey || e.ctrlKey || e.shiftKey) return;
      const url = new URL(link.href, window.location.href);
      if (url.origin === window.location.origin && /\/book-demo\/?$/.test(url.pathname)) {
        e.preventDefault();
        open('demo');
      }
    });
  }

  // Auto-open once per visit.
  if (dialog.dataset.autoOpen === '1' && !storage('get')) {
    setTimeout(() => { if (!document.hidden) open(); }, Number(dialog.dataset.delay) || 1200);
  }

  /* ---------------- calendar ---------------- */
  const monthLabel = dialog.querySelector('[data-cal-month]');
  const grid = dialog.querySelector('[data-cal-grid]');
  const prev = dialog.querySelector('[data-cal-prev]');
  const next = dialog.querySelector('[data-cal-next]');
  const slotsEl = dialog.querySelector('[data-slots]');
  const slotsDay = dialog.querySelector('[data-slots-day]');
  const formatBtns = [...dialog.querySelectorAll('[data-hour-format]')];

  const [startH, startM] = (dialog.dataset.slotStart || '09:00').split(':').map(Number);
  const [endH, endM] = (dialog.dataset.slotEnd || '17:00').split(':').map(Number);
  const daysAhead = Number(dialog.dataset.daysAhead) || 45;

  const today = new Date();
  today.setHours(0, 0, 0, 0);
  const maxDate = new Date(today);
  maxDate.setDate(maxDate.getDate() + daysAhead);

  let view = new Date(today.getFullYear(), today.getMonth(), 1);
  let selectedDate = null;
  let selectedSlot = null;
  let hour12 = true;

  const sameDay = (a, b) => a && b && a.getFullYear() === b.getFullYear() && a.getMonth() === b.getMonth() && a.getDate() === b.getDate();

  const slotsFor = (date) => {
    const out = [];
    const earliest = new Date(Date.now() + 60 * 60 * 1000); // at least 1h from now
    for (let m = startH * 60 + startM; m + 30 <= endH * 60 + endM; m += 30) {
      const d = new Date(date);
      d.setHours(Math.floor(m / 60), m % 60, 0, 0);
      if (d > earliest) out.push(d);
    }
    return out;
  };

  const isAvailable = (date) => {
    const day = date.getDay();
    return date >= today && date <= maxDate && day !== 0 && day !== 6 && slotsFor(date).length > 0;
  };

  const fmtTime = (d) => d.toLocaleTimeString([], { hour: 'numeric', minute: '2-digit', hour12 });
  const fmtDay = (d) => d.toLocaleDateString([], { weekday: 'short', day: 'numeric', month: 'short' });

  const renderMonth = () => {
    monthLabel.textContent = view.toLocaleDateString([], { month: 'long', year: 'numeric' });
    prev.disabled = view <= new Date(today.getFullYear(), today.getMonth(), 1);
    next.disabled = new Date(view.getFullYear(), view.getMonth() + 1, 1) > maxDate;

    grid.innerHTML = '';
    const first = view.getDay();
    for (let i = 0; i < first; i++) grid.appendChild(document.createElement('span'));
    const daysInMonth = new Date(view.getFullYear(), view.getMonth() + 1, 0).getDate();
    for (let n = 1; n <= daysInMonth; n++) {
      const date = new Date(view.getFullYear(), view.getMonth(), n);
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'cal__day';
      btn.textContent = String(n);
      btn.setAttribute('aria-label', date.toLocaleDateString([], { weekday: 'long', day: 'numeric', month: 'long' }));
      if (sameDay(date, today)) btn.setAttribute('aria-current', 'date');
      const available = isAvailable(date);
      btn.disabled = !available;
      btn.setAttribute('aria-pressed', String(sameDay(date, selectedDate)));
      if (available) btn.addEventListener('click', () => selectDate(date));
      grid.appendChild(btn);
    }
  };

  const renderSlots = () => {
    slotsEl.innerHTML = '';
    if (!selectedDate) {
      slotsDay.textContent = 'Pick a date';
      return;
    }
    slotsDay.textContent = fmtDay(selectedDate);
    slotsFor(selectedDate).forEach((d) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'slot';
      btn.setAttribute('role', 'listitem');
      btn.textContent = fmtTime(d);
      btn.setAttribute('aria-pressed', String(selectedSlot?.getTime() === d.getTime()));
      btn.addEventListener('click', () => selectSlot(d));
      slotsEl.appendChild(btn);
    });
  };

  function selectDate(date) {
    selectedDate = date;
    renderMonth();
    renderSlots();
  }

  const isoWithOffset = (d) => {
    const off = -d.getTimezoneOffset();
    const sign = off >= 0 ? '+' : '-';
    return `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}T${pad(d.getHours())}:${pad(d.getMinutes())}:00`
      + `${sign}${pad(Math.floor(Math.abs(off) / 60))}:${pad(Math.abs(off) % 60)}`;
  };

  function selectSlot(d) {
    selectedSlot = d;
    slotInput.value = isoWithOffset(d);
    const label = `${fmtDay(d)}, ${fmtTime(d)}`;
    pickedText.textContent = `Demo on ${label}`;
    picked.hidden = false;
    submitLabel.textContent = 'Request this demo time';
    setIntent('demo');
    renderSlots();
  }

  function clearSlot() {
    selectedSlot = null;
    slotInput.value = '';
    picked.hidden = true;
    submitLabel.textContent = 'Request a call back';
    renderSlots();
  }

  dialog.querySelector('[data-lead-clear]')?.addEventListener('click', clearSlot);
  prev.addEventListener('click', () => { view = new Date(view.getFullYear(), view.getMonth() - 1, 1); renderMonth(); });
  next.addEventListener('click', () => { view = new Date(view.getFullYear(), view.getMonth() + 1, 1); renderMonth(); });
  formatBtns.forEach((btn) => btn.addEventListener('click', () => {
    hour12 = btn.dataset.hourFormat === '12';
    formatBtns.forEach((b) => b.setAttribute('aria-pressed', String(b === btn)));
    renderSlots();
    if (selectedSlot) pickedText.textContent = `Demo on ${fmtDay(selectedSlot)}, ${fmtTime(selectedSlot)}`;
  }));

  // Start on the first available day.
  const firstOpen = new Date(today);
  while (!isAvailable(firstOpen) && firstOpen <= maxDate) firstOpen.setDate(firstOpen.getDate() + 1);
  if (firstOpen <= maxDate) {
    selectedDate = new Date(firstOpen);
    view = new Date(firstOpen.getFullYear(), firstOpen.getMonth(), 1);
  }
  renderMonth();
  renderSlots();

  /* ---------------- submit ---------------- */
  bindAjaxForm(form, {
    onSuccess: (data) => {
      form.hidden = true;
      doneText.textContent = data.message;
      done.hidden = false;
      done.focus();
    },
  });
}
