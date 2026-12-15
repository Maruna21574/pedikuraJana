(() => {
  'use strict';
  const side = document.querySelector('[data-side]');
  const menu = document.querySelector('[data-menu]');
  menu?.addEventListener('click', (e) => {
    e.stopPropagation();
    menu.setAttribute('aria-expanded', String(side.classList.toggle('open')));
  });
  document.addEventListener('click', (e) => {
    if (side?.classList.contains('open') && !side.contains(e.target)) side.classList.remove('open');
  });

  // potvrzení nevratných akcí
  document.addEventListener('submit', (e) => {
    const msg = e.submitter?.dataset.confirm;
    if (msg && !window.confirm(msg)) e.preventDefault();
  });

  // ruční rezervace: délka a cena se dopočítají z naklikaných služeb
  const form = document.querySelector('[data-booking-form]');
  if (form) {
    const dur = form.querySelector('[name=duration]');
    const price = form.querySelector('[name=price]');
    form.addEventListener('change', (e) => {
      if (e.target.name !== 'sluzby[]') return;
      let m = 0, p = 0;
      form.querySelectorAll('[name="sluzby[]"]:checked').forEach((c) => { m += +c.dataset.min || 0; p += +c.dataset.price || 0; });
      if (m) dur.value = m;
      price.value = p;
    });
  }

  // nové video: úvodní obrázek vytvoří prohlížeč z videa
  const file = document.querySelector('[data-video-file]');
  const poster = document.querySelector('[data-video-poster]');
  file?.addEventListener('change', () => {
    poster.value = '';
    const f = file.files[0];
    if (!f) return;
    const v = document.createElement('video');
    v.muted = true; v.playsInline = true; v.preload = 'auto';
    v.src = URL.createObjectURL(f);
    v.addEventListener('loadeddata', () => { v.currentTime = Math.min(0.5, (v.duration || 1) / 2); }, { once: true });
    v.addEventListener('seeked', () => {
      const s = Math.min(1, 720 / Math.max(v.videoWidth, v.videoHeight));
      const c = document.createElement('canvas');
      c.width = v.videoWidth * s; c.height = v.videoHeight * s;
      c.getContext('2d').drawImage(v, 0, 0, c.width, c.height);
      poster.value = c.toDataURL('image/jpeg', 0.8);
      URL.revokeObjectURL(v.src);
    }, { once: true });
  });
})();
