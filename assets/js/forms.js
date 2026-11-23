/**
 * Shared fetch-based form submit with accessible inline errors.
 * The server (handlers/demo-request.php) returns { ok, message, errors, csrf }.
 */
export function bindAjaxForm(form, { onSuccess, fallbackEmail = 'hello@loriva.ai' } = {}) {
  const status = form.querySelector('[data-form-status]');
  const submit = form.querySelector('button[type="submit"]');

  const clearErrors = () => {
    form.querySelectorAll('.field.has-error').forEach((field) => {
      field.classList.remove('has-error');
      field.querySelectorAll('[aria-invalid]').forEach((input) => {
        input.removeAttribute('aria-invalid');
        const keep = input.dataset.hint || '';
        if (keep) input.setAttribute('aria-describedby', keep); else input.removeAttribute('aria-describedby');
      });
      field.querySelectorAll('.field__error').forEach((p) => p.remove());
    });
  };

  const showStatus = (type, message) => {
    if (!status) return;
    status.hidden = false;
    status.className = `form__status form__status--${type}`;
    status.textContent = message;
    status.focus();
  };

  const showErrors = (errors) => {
    Object.entries(errors || {}).forEach(([name, msg]) => {
      const input = form.querySelector(`[name="${CSS.escape(name)}"]`);
      const field = input?.closest('.field');
      if (!field) return;
      field.classList.add('has-error');
      input.setAttribute('aria-invalid', 'true');
      const p = document.createElement('p');
      p.className = 'field__error';
      p.id = `${input.id || name}-error`;
      p.textContent = msg;
      field.appendChild(p);
      input.setAttribute('aria-describedby', [input.dataset.hint, p.id].filter(Boolean).join(' '));
    });
  };

  form.addEventListener('submit', async (event) => {
    event.preventDefault();
    clearErrors();
    if (status) status.hidden = true;

    // Light client-side check for required fields; the server validates everything again.
    const missing = [...form.querySelectorAll('[required]')].filter((el) => !el.value.trim());
    if (missing.length) {
      showErrors(Object.fromEntries(missing.map((el) => [el.name, 'This field is required.'])));
      missing[0].focus();
      return;
    }

    submit?.setAttribute('aria-busy', 'true');
    try {
      const res = await fetch(form.action, {
        method: 'POST',
        body: new FormData(form),
        headers: { Accept: 'application/json', 'X-Requested-With': 'fetch' },
        credentials: 'same-origin',
      });
      const data = await res.json();
      const token = form.querySelector('[name="csrf_token"]');
      if (data.csrf && token) token.value = data.csrf;
      if (data.ok) {
        onSuccess?.(data);
      } else {
        showErrors(data.errors);
        showStatus('error', data.message || 'Please check the highlighted fields.');
      }
    } catch {
      showStatus('error', `Something went wrong sending your request. Please try again or email ${fallbackEmail}.`);
    } finally {
      submit?.removeAttribute('aria-busy');
    }
  });

  return { showStatus, clearErrors };
}
