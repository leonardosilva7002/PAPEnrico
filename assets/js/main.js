document.addEventListener('DOMContentLoaded', () => {
  const $  = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];

  /* Header muda ao fazer scroll */
  const header = $('.header');
  if (header) {
    const onScroll = () => header.classList.toggle('scrolled', window.scrollY > 30);
    onScroll(); window.addEventListener('scroll', onScroll, { passive: true });
  }

  /* Menu mobile */
  const burger = $('.burger'), menu = $('.menu');
  burger?.addEventListener('click', () => menu.classList.toggle('open'));
  $$('.menu a').forEach(a => a.addEventListener('click', () => menu.classList.remove('open')));

  /* Aparecer ao fazer scroll */
  const io = new IntersectionObserver((entries) => {
    entries.forEach(en => { if (en.isIntersecting) { en.target.classList.add('in'); io.unobserve(en.target); } });
  }, { threshold: .12 });
  $$('.reveal').forEach(el => { el.style.setProperty('--d', (el.dataset.delay || 0) + 's'); io.observe(el); });

  /* Mensagens flash desaparecem sozinhas */
  $$('.flashes .flash').forEach(f => setTimeout(() => { f.classList.add('out'); setTimeout(() => f.remove(), 400); }, 4500));

  /* Toast */
  window.toast = (msg, type = 'success') => {
    let box = $('.flashes');
    if (!box) { box = document.createElement('div'); box.className = 'flashes'; document.body.appendChild(box); }
    const t = document.createElement('div'); t.className = 'toast ' + type; t.textContent = msg; box.appendChild(t);
    setTimeout(() => { t.classList.add('out'); setTimeout(() => t.remove(), 400); }, 3200);
  };

  /* ---- Página do produto ---- */
  const form = $('#buyForm');
  if (form) {
    const main = $('#mainImg');
    $$('.thumbs button').forEach(b => b.addEventListener('click', () => {
      $$('.thumbs button').forEach(x => x.classList.remove('active')); b.classList.add('active');
      main.style.opacity = 0;
      setTimeout(() => { main.src = b.dataset.src; main.style.opacity = 1; }, 180);
    }));

    const qtyInput = $('#qty'), note = $('#stockNote');
    $$('input[name=tamanho]', form).forEach(r => r.addEventListener('change', () => {
      const s = +r.dataset.stock;
      note.textContent = s <= 3 ? `Últimas ${s} unidades!` : 'Em stock';
      qtyInput.max = s; if (+qtyInput.value > s) qtyInput.value = s;
    }));
    $('#minus').addEventListener('click', () => qtyInput.value = Math.max(1, +qtyInput.value - 1));
    $('#plus').addEventListener('click', () => qtyInput.value = Math.min(+qtyInput.max || 99, +qtyInput.value + 1));

    form.addEventListener('submit', async (e) => {
      e.preventDefault();
      if (!$('input[name=tamanho]:checked', form)) return toast('Escolhe um tamanho primeiro.', 'error');
      const btn = $('button[type=submit]', form); btn.disabled = true;
      try {
        const res = await fetch(form.action, { method: 'POST', body: new FormData(form) });
        const data = await res.json();
        toast(data.message, data.ok ? 'success' : 'error');
        if (data.ok) {
          const b = $('.badge') || (() => { const n = document.createElement('span'); n.className = 'badge'; $('.cart-link').appendChild(n); return n; })();
          b.textContent = data.count; b.classList.remove('bump'); void b.offsetWidth; b.classList.add('bump');
        }
      } catch { toast('Erro de ligação. Tenta novamente.', 'error'); }
      btn.disabled = false;
    });
  }

  /* Confirmações em formulários */
  if (!document.body.classList.contains('admin')) $$('form[data-confirm]').forEach(f => f.addEventListener('submit', e => { if (!confirm(f.dataset.confirm)) e.preventDefault(); }));

  /* Aviso de cookies */
  const bar = $('#cookieBar');
  if (bar && !localStorage.getItem('cookies_ok')) {
    bar.hidden = false;
    $('#cookieOk').addEventListener('click', () => { localStorage.setItem('cookies_ok', '1'); bar.hidden = true; });
  }

  /* Carrinho: atualizar quantidade automaticamente */
  $$('.qty-auto').forEach(i => i.addEventListener('change', () => i.form.submit()));
});
