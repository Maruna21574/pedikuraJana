(() => {
  'use strict';
  const side = document.querySelector('[data-side]');
  document.querySelectorAll('[data-menu]').forEach((menu) => menu.addEventListener('click', (e) => {
    e.stopPropagation();
    menu.setAttribute('aria-expanded', String(side.classList.toggle('open')));
  }));

  // když je v zavřené položce neplatné pole, položku otevřít, ať je chyba vidět
  document.addEventListener('invalid', (e) => {
    for (let d = e.target.closest('details'); d; d = d.parentElement.closest('details')) d.open = true;
  }, true);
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

  // fotky z telefonu se zmenší už před odesláním (rychlejší nahrání, žádné limity serveru)
  const shrink = async (f) => {
    if (!/^image\/(jpeg|png|webp)$/.test(f.type)) return f;
    try {
      const bmp = await createImageBitmap(f, { imageOrientation: 'from-image' });
      const s = 2000 / Math.max(bmp.width, bmp.height);
      if (s >= 1) { bmp.close(); return f; }
      const c = document.createElement('canvas');
      c.width = Math.round(bmp.width * s);
      c.height = Math.round(bmp.height * s);
      const g = c.getContext('2d');
      g.fillStyle = '#fff';
      g.fillRect(0, 0, c.width, c.height);
      g.imageSmoothingQuality = 'high';
      g.drawImage(bmp, 0, 0, c.width, c.height);
      bmp.close();
      const blob = await new Promise((r) => c.toBlob(r, 'image/jpeg', 0.88));
      return blob ? new File([blob], f.name.replace(/\.\w+$/, '') + '.jpg', { type: 'image/jpeg' }) : f;
    } catch { return f; }
  };
  document.addEventListener('change', async (e) => {
    const input = e.target;
    if (!input.matches?.('input[type=file][accept^="image/"]') || !input.files.length) return;
    const buttons = [...input.form.querySelectorAll('.save button, button:not([type=button])')];
    buttons.forEach((b) => { b.disabled = true; });
    try {
      const dt = new DataTransfer();
      for (const f of input.files) dt.items.add(await shrink(f));
      input.files = dt.files;
    } finally {
      buttons.forEach((b) => { b.disabled = false; });
    }
  });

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
