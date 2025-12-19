// js/app.js

// 1) Autocerrar alerts de Bootstrap (si no son 'danger')
document.querySelectorAll('.alert').forEach(a => {
  const isDanger = a.classList.contains('alert-danger');
  if (!isDanger) {
    setTimeout(() => {
      const alert = new bootstrap.Alert(a);
      alert.close();
    }, 3500);
  }
});

// 2) Autofocus en el primer input de cada modal al abrir
document.querySelectorAll('.modal').forEach(m => {
  m.addEventListener('shown.bs.modal', () => {
    const first = m.querySelector('input, select, textarea');
    if (first) first.focus();
  });
});

// 3) Estado "cargando" en botones submit (evita doble envío)
document.querySelectorAll('form').forEach(f => {
  f.addEventListener('submit', () => {
    const btn = f.querySelector('button[type="submit"], button:not([type])');
    if (btn && !btn.dataset.locked) {
      btn.dataset.locked = "1";
      const original = btn.innerHTML;
      btn.dataset.original = original;
      btn.disabled = true;
      btn.innerHTML = 'Guardando…';
      setTimeout(() => { // fallback por si la navegación no ocurre
        btn.disabled = false;
        btn.innerHTML = btn.dataset.original || original;
        delete btn.dataset.locked;
      }, 6000);
    }
  });
});

// 4) Tooltip rápido (si luego agregas data-bs-toggle="tooltip")
document.addEventListener('DOMContentLoaded', () => {
  const tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
  tooltipTriggerList.forEach(el => new bootstrap.Tooltip(el));
});
