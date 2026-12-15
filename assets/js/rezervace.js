(() => {
  'use strict';
  const form = document.querySelector('[data-rz]');
  if (!form) return;
  const $ = (s) => form.querySelector(s);
  const checks = [...form.querySelectorAll('input[name="sluzby[]"]')];
  const day = $('[data-rz-den]');
  const time = $('[data-rz-cas]');
  const MONTHS = ['Leden', 'Únor', 'Březen', 'Duben', 'Květen', 'Červen', 'Červenec', 'Srpen', 'Září', 'Říjen', 'Listopad', 'Prosinec'];
  const DAYS = ['neděle', 'pondělí', 'úterý', 'středa', 'čtvrtek', 'pátek', 'sobota'];
  const pad = (n) => String(n).padStart(2, '0');
  const now = new Date();
  const first = new Date(now.getFullYear(), now.getMonth(), 1);
  const horizon = new Date(now.getFullYear(), now.getMonth(), now.getDate() + Number(form.dataset.horizon));
  let view = day.value ? new Date(+day.value.slice(0, 4), +day.value.slice(5, 7) - 1, 1) : new Date(first);
  let free = {}, cache = {}, request = 0, autoSkip = !day.value;

  const chosen = () => checks.filter((c) => c.checked);
  const minutes = () => chosen().reduce((s, c) => s + Math.max(5, +c.dataset.min), 0);
  const duration = (m) => (m < 60 ? `${m} min` : `${Math.floor(m / 60)} h${m % 60 ? ` ${m % 60} min` : ''}`);
  const label = (iso) => {
    const d = new Date(+iso.slice(0, 4), +iso.slice(5, 7) - 1, +iso.slice(8));
    return `${DAYS[d.getDay()]} ${d.getDate()}. ${d.getMonth() + 1}.`;
  };
  const el = (tag, cls, text) => {
    const n = document.createElement(tag);
    if (cls) n.className = cls;
    if (text !== undefined) n.textContent = text;
    return n;
  };

  function summary() {
    const list = $('[data-rz-list]');
    const sel = chosen();
    list.replaceChildren(...(sel.length ? sel.map((c) => el('li', '', c.dataset.name)) : [el('li', 'rz-sum__none', 'Zatím nic nevybráno')]));
    $('[data-rz-dur]').textContent = sel.length ? duration(minutes()) : '–';
    const price = sel.reduce((s, c) => s + +c.dataset.price, 0);
    const from = sel.some((c) => c.dataset.from === '1');
    $('[data-rz-price]').textContent = !sel.length ? '–' : price ? `${from ? 'od ' : ''}${price.toLocaleString('cs-CZ')} Kč` : 'dle domluvy';
    $('[data-rz-term]').textContent = day.value && time.value ? `${label(day.value)} v ${time.value}` : '–';
  }

  function renderTimes() {
    const box = $('[data-rz-times]');
    const slots = free[day.value] || [];
    if (time.value && day.value in free && !slots.includes(time.value)) time.value = '';
    $('[data-rz-daylabel]').textContent = day.value && slots.length ? `Volné časy: ${label(day.value)}` : 'Vyberte den v kalendáři';
    box.replaceChildren(...slots.map((s) => {
      const b = el('button', s === time.value ? 'is-on' : '', s);
      b.type = 'button';
      b.addEventListener('click', () => { time.value = s; renderTimes(); summary(); });
      return b;
    }));
  }

  function renderCal() {
    const y = view.getFullYear(), m = view.getMonth();
    $('[data-rz-month]').textContent = `${MONTHS[m]} ${y}`;
    $('[data-rz-prev]').disabled = view <= first;
    $('[data-rz-next]').disabled = new Date(y, m + 1, 1) > horizon;
    const cells = [];
    for (let i = (new Date(y, m, 1).getDay() + 6) % 7; i > 0; i--) cells.push(el('span'));
    for (let d = 1, n = new Date(y, m + 1, 0).getDate(); d <= n; d++) {
      const iso = `${y}-${pad(m + 1)}-${pad(d)}`;
      const b = el('button', iso === day.value ? 'is-on' : '', String(d));
      b.type = 'button';
      b.disabled = !free[iso];
      b.addEventListener('click', () => {
        day.value = iso; time.value = '';
        renderCal(); renderTimes(); summary();
        if (window.matchMedia('(max-width: 720px)').matches) $('.rz-times').scrollIntoView({ behavior: 'smooth', block: 'nearest' });
      });
      cells.push(b);
    }
    $('[data-rz-days]').replaceChildren(...cells);
  }

  async function load() {
    const min = minutes();
    $('[data-rz-empty]').hidden = min > 0;
    $('[data-rz-when]').hidden = min === 0;
    if (!min) { day.value = ''; time.value = ''; summary(); return; }
    const month = `${view.getFullYear()}-${pad(view.getMonth() + 1)}`;
    const key = `${month}|${min}`;
    const mine = ++request;
    if (!cache[key]) {
      $('[data-rz-when]').classList.add('is-loading');
      try {
        const r = await fetch(`${form.dataset.endpoint}?volne=${month}&min=${min}`);
        if (!r.ok) throw new Error(r.status);
        cache[key] = await r.json();
      } catch (e) {
        $('[data-rz-daylabel]').textContent = 'Termíny se nepodařilo načíst. Zkuste to prosím znovu nebo zavolejte.';
        return;
      } finally {
        $('[data-rz-when]').classList.remove('is-loading');
      }
    }
    if (mine !== request) return;
    free = cache[key];
    // když v aktuálním měsíci už nic volného není, rovnou ukázat další
    const next = new Date(view.getFullYear(), view.getMonth() + 1, 1);
    if (autoSkip && !Object.keys(free).length && next <= horizon) { view = next; return load(); }
    autoSkip = false;
    if (day.value.startsWith(month) && !free[day.value]) { day.value = ''; time.value = ''; }
    renderCal(); renderTimes(); summary();
  }

  checks.forEach((c) => c.addEventListener('change', () => {
    c.closest('.rz-step').classList.remove('has-error');
    summary(); load();
  }));
  $('[data-rz-prev]').addEventListener('click', () => { view = new Date(view.getFullYear(), view.getMonth() - 1, 1); autoSkip = false; load(); });
  $('[data-rz-next]').addEventListener('click', () => { view = new Date(view.getFullYear(), view.getMonth() + 1, 1); autoSkip = false; load(); });

  form.addEventListener('submit', () => {
    const b = form.querySelector('button[type="submit"]');
    setTimeout(() => { b.disabled = true; }, 0);
  });
  window.addEventListener('pageshow', () => { form.querySelector('button[type="submit"]').disabled = false; });

  form.querySelector('.form-alert, .has-error')?.scrollIntoView({ block: 'center' });
  summary();
  load();
})();
