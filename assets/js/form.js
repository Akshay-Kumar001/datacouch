const form = document.querySelector('#enquiry-form');
const statusEl = document.querySelector('.status');
const submit = form.querySelector('[type="submit"]');

const showErrors = (errors) => {
  form.querySelectorAll('.error').forEach((el) => {
    const id = el.id.replace('-error', '');
    el.textContent = errors[id] || '';
    form.elements[id].setAttribute('aria-invalid', String(Boolean(errors[id])));
  });
  form.querySelector('[aria-invalid="true"]')?.focus();
};

form.addEventListener('submit', async (event) => {
  event.preventDefault();
  if (submit.disabled) return;
  submit.disabled = true;
  submit.textContent = 'Sending…';
  statusEl.textContent = '';
  let done = false;
  try {
    const res = await fetch(form.getAttribute('action'), { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
    const data = await res.json();
    showErrors(data.errors || {});
    statusEl.textContent = data.message;
    if (data.ok) {
      done = true;
      form.reset();
      setTimeout(() => location.assign(data.redirect), 1500);
    }
  } catch {
    statusEl.textContent = 'Something went wrong. Check your connection and try again.';
  } finally {
    submit.disabled = done;
    submit.textContent = done ? 'Sent' : 'Send enquiry';
  }
});
