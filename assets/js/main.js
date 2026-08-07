/* ICON Garaj — main.js */
(function () {
  'use strict';

  /* ── Header scroll ─────────────────────────────── */
  const hdr = document.getElementById('hdr');
  if (hdr) {
    window.addEventListener('scroll', () => hdr.classList.toggle('solid', window.scrollY > 60), { passive: true });
  }

  /* ── Burger / mobile nav ───────────────────────── */
  const burger = document.getElementById('burger');
  const mnav = document.getElementById('mnav');
  if (burger && mnav) {
    const toggle = (force) => {
      const open = force !== undefined ? force : !mnav.classList.contains('open');
      mnav.classList.toggle('open', open);
      burger.classList.toggle('open', open);
      document.body.classList.toggle('nav-locked', open);
      burger.setAttribute('aria-expanded', open);
      mnav.setAttribute('aria-hidden', !open);
    };
    burger.addEventListener('click', () => toggle());
    burger.addEventListener('keydown', (e) => { if (e.key === 'Enter' || e.key === ' ') { e.preventDefault(); toggle(); } });
    mnav.querySelectorAll('a').forEach((a) => a.addEventListener('click', () => toggle(false)));
    mnav.querySelectorAll('.mnav-group > button').forEach((btn) =>
      btn.addEventListener('click', () => btn.parentElement.classList.toggle('open'))
    );
    window.addEventListener('resize', () => { if (window.innerWidth > 1100) toggle(false); });
  }

  /* ── Hero slider ───────────────────────────────── */
  const slides = [...document.querySelectorAll('.slide')];
  if (slides.length) {
    const dots = [...document.querySelectorAll('.h-dot')];
    const cnow = document.getElementById('cnow');
    const prog = document.getElementById('h-prog');
    const TOTAL = slides.length, DUR = 6500;
    let cur = 0, autoT;

    function showSlide(n) {
      slides[cur].classList.remove('active');
      cur = (n + TOTAL) % TOTAL;
      slides[cur].classList.add('active');
      dots.forEach((d, i) => d.classList.toggle('on', i === cur));
      if (cnow) cnow.textContent = String(cur + 1).padStart(2, '0');
      startProg();
    }
    function startProg() {
      clearTimeout(autoT);
      if (prog) {
        prog.style.transition = 'none'; prog.style.width = '0%';
        requestAnimationFrame(() => requestAnimationFrame(() => {
          prog.style.transition = 'width ' + DUR + 'ms linear'; prog.style.width = '100%';
        }));
      }
      autoT = setTimeout(() => showSlide(cur + 1), DUR);
    }
    const nx = document.getElementById('harr-n'), pv = document.getElementById('harr-p');
    if (nx) nx.addEventListener('click', () => showSlide(cur + 1));
    if (pv) pv.addEventListener('click', () => showSlide(cur - 1));
    dots.forEach((d, i) => d.addEventListener('click', () => showSlide(i)));
    startProg();
  }

  /* ── Price brand tabs (dinamik, data-brand ile) ── */
  const tabs = [...document.querySelectorAll('.btab')];
  const panels = [...document.querySelectorAll('.price-panel')];
  if (tabs.length && panels.length) {
    tabs.forEach((b) => b.addEventListener('click', () => {
      const brand = b.dataset.brand;
      tabs.forEach((x) => x.classList.toggle('on', x === b));
      panels.forEach((p) => { p.style.display = p.dataset.brand === brand ? '' : 'none'; });
      const t = document.getElementById('price-title');
      const i = document.getElementById('price-intro-text');
      if (t && b.dataset.title) t.innerHTML = b.dataset.title;
      if (i && b.dataset.intro) i.textContent = b.dataset.intro;
    }));
  }

  /* ── Logo fallback ─────────────────────────────── */
  document.querySelectorAll('.bb-logo,.brand-card img').forEach((img) => {
    img.addEventListener('error', function () {
      this.style.display = 'none';
      const span = document.createElement('span');
      span.style.cssText = 'font-family:Bebas Neue,sans-serif;font-size:14px;letter-spacing:3px;color:rgba(255,255,255,.4)';
      span.textContent = this.alt;
      this.parentNode.insertBefore(span, this);
    });
  });
})();

/* ═══════════════ RANDEVU POPUP + TAKVİM ═══════════════ */
(function () {
  'use strict';
  const ov = document.getElementById('appt');
  if (!ov) return;

  const box = ov.querySelector('.appt-box');
  const closeBtn = document.getElementById('appt-x');
  const daysEl = document.getElementById('cal-days');
  const monEl = document.getElementById('cal-mon');
  const slotsEl = document.getElementById('ap-slots');
  const errEl = document.getElementById('ap-err');
  const sumEl = document.getElementById('ap-sum');
  const sendBtn = document.getElementById('ap-send');

  const MONTHS = ['Ocak','Şubat','Mart','Nisan','Mayıs','Haziran','Temmuz','Ağustos','Eylül','Ekim','Kasım','Aralık'];
  const today = new Date(); today.setHours(0, 0, 0, 0);
  let view = new Date(today.getFullYear(), today.getMonth(), 1);
  let picked = null;   // Date
  let pickedTime = null;

  /* ── Aç / kapat ─────────────────────────────── */
  function open() {
    ov.classList.add('on');
    ov.setAttribute('aria-hidden', 'false');
    document.body.classList.add('nav-locked');
    const mnav = document.getElementById('mnav');
    if (mnav && mnav.classList.contains('open')) document.getElementById('burger').click();
    render();
  }
  function close() {
    ov.classList.remove('on');
    ov.setAttribute('aria-hidden', 'true');
    document.body.classList.remove('nav-locked');
  }
  document.querySelectorAll('.js-appt').forEach((b) => b.addEventListener('click', (e) => { e.preventDefault(); open(); }));
  if (closeBtn) closeBtn.addEventListener('click', close);
  ov.addEventListener('click', (e) => { if (e.target === ov) close(); });
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && ov.classList.contains('on')) close(); });

  /* ── Takvim ─────────────────────────────────── */
  function sameDay(a, b) { return a && b && a.toDateString() === b.toDateString(); }

  function render() {
    monEl.textContent = MONTHS[view.getMonth()] + ' ' + view.getFullYear();
    daysEl.innerHTML = '';
    const first = new Date(view.getFullYear(), view.getMonth(), 1);
    const total = new Date(view.getFullYear(), view.getMonth() + 1, 0).getDate();
    let lead = (first.getDay() + 6) % 7; // Pazartesi = 0
    for (let i = 0; i < lead; i++) daysEl.appendChild(document.createElement('span'));

    const limit = new Date(today); limit.setMonth(limit.getMonth() + 3); // 3 ay ileri

    for (let d = 1; d <= total; d++) {
      const date = new Date(view.getFullYear(), view.getMonth(), d);
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'cal-d';
      btn.textContent = d;
      const isSunday = date.getDay() === 0;
      const disabled = date < today || isSunday || date > limit;
      if (disabled) { btn.disabled = true; btn.classList.add('off'); }
      if (sameDay(date, today)) btn.classList.add('now');
      if (sameDay(date, picked)) btn.classList.add('on');
      btn.addEventListener('click', () => {
        picked = date;
        daysEl.querySelectorAll('.cal-d').forEach((x) => x.classList.remove('on'));
        btn.classList.add('on');
        updateSummary();
      });
      daysEl.appendChild(btn);
    }
    document.getElementById('cal-prev').disabled =
      view.getFullYear() === today.getFullYear() && view.getMonth() === today.getMonth();
  }

  document.getElementById('cal-prev').addEventListener('click', () => {
    view = new Date(view.getFullYear(), view.getMonth() - 1, 1); render();
  });
  document.getElementById('cal-next').addEventListener('click', () => {
    view = new Date(view.getFullYear(), view.getMonth() + 1, 1); render();
  });

  /* ── Saat slotları ──────────────────────────── */
  slotsEl.querySelectorAll('.slot').forEach((s) => s.addEventListener('click', () => {
    slotsEl.querySelectorAll('.slot').forEach((x) => x.classList.remove('on'));
    s.classList.add('on');
    pickedTime = s.dataset.t;
    updateSummary();
  }));

  /* ── Özet ───────────────────────────────────── */
  function fmt(d) {
    return String(d.getDate()).padStart(2, '0') + ' ' + MONTHS[d.getMonth()] + ' ' + d.getFullYear();
  }
  function updateSummary() {
    if (picked && pickedTime) {
      sumEl.hidden = false;
      sumEl.innerHTML = '<b>Seçilen randevu:</b> ' + fmt(picked) + ' — ' + pickedTime;
      errEl.hidden = true;
    }
  }
  function showErr(msg) { errEl.hidden = false; errEl.textContent = msg; }

  /* ── WhatsApp gönderimi ─────────────────────── */
  sendBtn.addEventListener('click', () => {
    const v = (id) => (document.getElementById(id).value || '').trim();
    const brand = v('ap-brand'), model = v('ap-model');

    if (!brand)      return showErr('Lütfen araç markasını seçin.');
    if (!model)      return showErr('Lütfen araç modeli ve yılını yazın.');
    if (!picked)     return showErr('Lütfen takvimden bir tarih seçin.');
    if (!pickedTime) return showErr('Lütfen bir saat seçin.');
    errEl.hidden = true;

    const site = sendBtn.dataset.site || 'ICON Garaj';
    const L = [];
    L.push(site + ' — Randevu Talebi');
    L.push('');
    if (v('ap-name'))    L.push('Ad Soyad: ' + v('ap-name'));
    if (v('ap-phone'))   L.push('Telefon: ' + v('ap-phone'));
    L.push('Araç Markası: ' + brand);
    L.push('Model / Yıl: ' + model);
    if (v('ap-service')) L.push('Hizmet: ' + v('ap-service'));
    L.push('Tarih: ' + fmt(picked));
    L.push('Saat: ' + pickedTime);
    if (v('ap-note'))    L.push('Not: ' + v('ap-note'));

    const url = 'https://wa.me/' + sendBtn.dataset.wa + '?text=' + encodeURIComponent(L.join('\n'));
    window.open(url, '_blank', 'noopener');
  });
})();

/* ═══════════════ SSS AKORDİYON ═══════════════ */
(function () {
  document.querySelectorAll('.faq-q').forEach((q) => {
    q.addEventListener('click', () => {
      const item = q.parentElement;
      const wasOpen = item.classList.contains('open');
      item.parentElement.querySelectorAll('.faq-item').forEach((i) => i.classList.remove('open'));
      if (!wasOpen) item.classList.add('open');
    });
  });
})();
