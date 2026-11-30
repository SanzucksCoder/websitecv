// main.js - Tema, animasi scroll, hitung angka, pencarian skill, validasi form kontak
document.addEventListener('DOMContentLoaded', () => {
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // ===== 1. Theme Toggle (Dark/Light) =====
  const root = document.documentElement;
  const toggleBtn = document.querySelector('#themeToggle');
  if (toggleBtn) toggleBtn.addEventListener('click', () => {
    const next = root.getAttribute('data-theme') === 'dark' ? 'light' : 'dark';
    root.setAttribute('data-theme', next);
    try { localStorage.setItem('theme', next); } catch (e) {}
  });

  // ===== 2. Animasi muncul saat scroll + progress bar + counter =====
  const countUp = (el) => {
    const target = parseInt(el.dataset.count, 10) || 0;
    const suffix = el.dataset.suffix || '';
    if (reduceMotion) { el.textContent = target + suffix; return; }
    const start = performance.now(), dur = 1200;
    const tick = (now) => {
      const p = Math.min((now - start) / dur, 1);
      el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3))) + suffix;
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };
  const reveal = (el) => {
    el.classList.add('in');
    el.querySelectorAll('.skill-bar').forEach(b => b.classList.add('go'));
    el.querySelectorAll('[data-count]').forEach(countUp);
  };
  const items = document.querySelectorAll('.reveal');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach(en => { if (en.isIntersecting) { reveal(en.target); io.unobserve(en.target); } });
    }, { threshold: 0.12 });
    items.forEach(el => io.observe(el));
  } else {
    items.forEach(reveal);
  }

  // ===== 3. Fitur tambahan: pencarian skill =====
  const search = document.querySelector('#skillSearch');
  if (search) search.addEventListener('input', () => {
    const q = search.value.trim().toLowerCase();
    let shown = 0;
    document.querySelectorAll('.skill-item').forEach(el => {
      const match = el.dataset.name.includes(q);
      el.classList.toggle('d-none', !match);
      if (match) shown++;
    });
    document.querySelector('#skillEmpty').classList.toggle('d-none', shown > 0);
  });

  // ===== 4. Validasi form kontak =====
  const form = document.querySelector('#contactForm');
  if (form) {
    const alertBox = document.querySelector('#formAlert');
    const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/;
    const fields = { nama: form.nama, email: form.email, pesan: form.pesan };
    const rules = {
      nama:  v => v.trim().length >= 3,
      email: v => emailRegex.test(v.trim()),
      pesan: v => v.trim().length >= 10,
    };
    // Tandai field yang bermasalah dengan border merah
    const mark = (key) => fields[key].classList.toggle('is-invalid', !rules[key](fields[key].value));
    Object.keys(fields).forEach(k => fields[k].addEventListener('input', () => {
      if (fields[k].classList.contains('is-invalid')) mark(k);
    }));

    form.addEventListener('submit', (e) => {
      const errors = [];
      if (!rules.nama(form.nama.value))   errors.push('Nama tidak boleh kosong dan minimal 3 karakter.');
      if (!rules.email(form.email.value)) errors.push('Format email tidak valid (contoh: nama@domain.com).');
      if (!rules.pesan(form.pesan.value)) errors.push('Pesan minimal 10 karakter.');
      Object.keys(fields).forEach(mark);

      if (errors.length) {
        e.preventDefault(); // batalkan submit
        alertBox.innerHTML = '';
        const alert = document.createElement('div');
        alert.className = 'alert alert-danger alert-dismissible fade show';
        alert.setAttribute('role', 'alert');
        alert.innerHTML = '<ul class="mb-0"></ul><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button>';
        errors.forEach(msg => {
          const li = document.createElement('li');
          li.textContent = msg;
          alert.querySelector('ul').appendChild(li);
        });
        alertBox.appendChild(alert);
        alert.scrollIntoView({ behavior: reduceMotion ? 'auto' : 'smooth', block: 'center' });
      }
    });
  }
});
