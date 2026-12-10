document.addEventListener('DOMContentLoaded', () => {
  const drop = document.querySelector('.drop'), input = document.querySelector('#imagens'), prev = document.querySelector('.previews');
  if (input) {
    const show = () => { prev.innerHTML = ''; [...input.files].forEach(f => { const i = document.createElement('img'); i.src = URL.createObjectURL(f); prev.appendChild(i); }); };
    input.addEventListener('change', show);
    ['dragenter', 'dragover'].forEach(e => drop.addEventListener(e, ev => { ev.preventDefault(); drop.classList.add('over'); }));
    ['dragleave', 'drop'].forEach(e => drop.addEventListener(e, ev => { ev.preventDefault(); drop.classList.remove('over'); }));
    drop.addEventListener('drop', ev => { input.files = ev.dataTransfer.files; show(); });
  }
  document.querySelectorAll('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));
});
