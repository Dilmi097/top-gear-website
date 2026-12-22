// Admin dashboard: confirm before deleting, and preview a photo before it uploads.
document.addEventListener('submit', (e) => {
  const msg = e.target.closest('form[data-confirm]')?.dataset.confirm;
  if (msg && !window.confirm(msg)) e.preventDefault();
});

document.querySelectorAll('input[type=file][data-preview]').forEach((input) => {
  const img = document.querySelector(input.dataset.preview);
  if (!img) return;
  input.addEventListener('change', () => {
    const f = input.files && input.files[0];
    if (!f) return;
    if (f.size > 12 * 1024 * 1024) { alert('That photo is over 12 MB. Please choose a smaller one.'); input.value = ''; return; }
    img.src = URL.createObjectURL(f);
    img.hidden = false;
  });
});

// Photo focus points: applied here because the page's security policy blocks inline styles.
document.querySelectorAll('img[data-focus]').forEach((img) => { img.style.objectPosition = img.dataset.focus; });

// Home page full: pick which job the new one replaces. Cancel turns "show on the home page" back off.
(() => {
  const modalEl = document.getElementById('swap');
  if (!modalEl || !window.bootstrap) return;
  const modal = bootstrap.Modal.getOrCreateInstance(modalEl);
  const form = document.getElementById('swap-form');
  const sw = document.getElementById('home');
  const hidden = document.getElementById('replace_id');
  const note = document.getElementById('replace-note');
  const newName = document.getElementById('swap-new');
  let mode = null; let picked = false;

  const open = (m, name) => {
    mode = m; picked = false;
    form.reset();
    newName.textContent = name || 'this job';
    modal.show();
  };

  form.addEventListener('submit', (e) => {
    const choice = form.querySelector('input[name="replace_id"]:checked');
    if (!choice) { e.preventDefault(); return; }
    if (mode === 'pick') {
      e.preventDefault();
      picked = true;
      hidden.value = choice.value;
      note.textContent = 'Replaces "' + choice.dataset.name + '" on the home page.';
      note.hidden = false;
      modal.hide();
    }
  });

  modalEl.addEventListener('hidden.bs.modal', () => {
    if (mode === 'pick' && !picked) { sw.checked = false; hidden.value = ''; note.hidden = true; }
    mode = null;
  });

  if (sw && sw.dataset.full) {
    sw.addEventListener('change', () => {
      if (sw.checked) open('pick', document.getElementById('t')?.value.trim());
      else { hidden.value = ''; note.hidden = true; }
    });
  }

  document.querySelectorAll('[data-swap]').forEach((b) => {
    b.addEventListener('click', () => { document.getElementById('swap-id').value = b.dataset.swap; open('post', b.dataset.swapName); });
  });
})();
