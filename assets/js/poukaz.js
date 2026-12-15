/* Vykreslení dárkového poukazu na plátno + stažení jako PNG / PDF a tisk. */
(() => {
  'use strict';
  const box = document.querySelector('[data-pk]');
  if (!box) return;
  const d = JSON.parse(box.dataset.pk);
  const canvas = box.querySelector('canvas');
  const c = canvas.getContext('2d');
  const W = canvas.width, H = canvas.height;
  const themes = {
    dark:  { bg1: '#3b3631', bg2: '#4a443d', text: '#ffffff', soft: '#DDD0BF', line: '#B8A590' },
    sand:  { bg1: '#EFE6D8', bg2: '#E2D4BF', text: '#3B3631', soft: '#6B5D4D', line: '#9C8467' },
    pearl: { bg1: '#FFFFFF', bg2: '#F5F1EA', text: '#3B3631', soft: '#6B5D4D', line: '#B8A590' },
  };
  const t = themes[d.theme] || themes.dark;
  const serif = "'Libre Caslon Text', Georgia, serif";
  const sans = "'Inter', Arial, sans-serif";

  function text(str, y, font, color, spacing = 0) {
    c.font = font; c.fillStyle = color; c.textAlign = 'center';
    if ('letterSpacing' in c) c.letterSpacing = spacing + 'px';
    c.fillText(str, W / 2, y);
    if ('letterSpacing' in c) c.letterSpacing = '0px';
  }
  function fit(str, size, max, weight = '') {
    let s = size;
    do { c.font = `${weight} ${s}px ${serif}`; if (c.measureText(str).width <= max) break; s -= 4; } while (s > 36);
    return `${weight} ${s}px ${serif}`;
  }
  function wrap(str, max) {
    const lines = []; let line = '';
    for (const word of str.split(/\s+/)) {
      for (const piece of word.match(/.{1,34}/gu) || []) {
        const probe = line ? line + ' ' + piece : piece;
        if (line && c.measureText(probe).width > max) { lines.push(line); line = piece; } else line = probe;
      }
    }
    if (line) lines.push(line);
    return lines;
  }

  function draw(logo) {
    const g = c.createLinearGradient(0, 0, W, H);
    g.addColorStop(0, t.bg1); g.addColorStop(1, t.bg2);
    c.fillStyle = g; c.fillRect(0, 0, W, H);
    c.strokeStyle = t.line; c.lineWidth = 3; c.strokeRect(70, 70, W - 140, H - 140);
    c.lineWidth = 1.5; c.strokeRect(96, 96, W - 192, H - 192);

    if (logo) {
      const r = 210, cy = 420;
      c.save(); c.beginPath(); c.arc(W / 2, cy, r, 0, Math.PI * 2); c.clip();
      c.drawImage(logo, W / 2 - r, cy - r, r * 2, r * 2); c.restore();
      c.beginPath(); c.arc(W / 2, cy, r + 8, 0, Math.PI * 2); c.lineWidth = 3; c.stroke();
    }
    text('DÁRKOVÝ POUKAZ', 790, `58px ${serif}`, t.soft, 18);
    text(d.amount, 1010, fit(d.amount, 220, W - 320), t.text);
    c.fillStyle = t.line; c.fillRect(W / 2 - 110, 1090, 220, 3);

    if (d.recipient) text('Pro: ' + d.recipient, 1225, fit('Pro: ' + d.recipient, 84, W - 320, 'italic'), t.text);
    const msg = d.message || 'Chvíle péče a odpočinku jen pro vás.';
    c.font = `italic 58px ${serif}`;
    let y = 1370;
    for (const line of wrap(msg, W - 400).slice(0, 5)) { text(line, y, `italic 58px ${serif}`, t.soft); y += 84; }
    if (d.sender) text('— ' + d.sender, y + 40, `52px ${serif}`, t.text);

    text('KÓD POUKAZU', 1800, `32px ${sans}`, t.soft, 10);
    text(d.code, 1880, `600 72px ${sans}`, t.text, 8);
    text('Platí do ' + d.valid, 1945, `38px ${sans}`, t.soft);
    text(`Přístrojová pedikúra JANA  ·  ${d.address}`, 2008, `31px ${sans}`, t.soft);
    text(`${d.phone}  ·  ${d.email}`, 2052, `31px ${sans}`, t.soft);
  }

  function save(blob, name) {
    const a = document.createElement('a');
    a.href = URL.createObjectURL(blob); a.download = name;
    document.body.append(a); a.click(); a.remove();
    setTimeout(() => URL.revokeObjectURL(a.href), 4000);
  }

  /* Jednostránkové PDF (A4) s poukazem jako JPEG, bez externí knihovny. */
  function pdf() {
    const bin = atob(canvas.toDataURL('image/jpeg', 0.92).split(',')[1]);
    const jpg = Uint8Array.from(bin, (ch) => ch.charCodeAt(0));
    const enc = new TextEncoder();
    const parts = []; const offsets = []; let len = 0;
    const push = (x) => { const b = typeof x === 'string' ? enc.encode(x) : x; parts.push(b); len += b.length; };
    const obj = (n, body) => { offsets[n] = len; push(`${n} 0 obj\n${body}\nendobj\n`); };
    const pw = 595, ph = 842, ih = ph - 40, iw = ih * W / H;
    push('%PDF-1.4\n');
    obj(1, '<< /Type /Catalog /Pages 2 0 R >>');
    obj(2, '<< /Type /Pages /Kids [3 0 R] /Count 1 >>');
    obj(3, `<< /Type /Page /Parent 2 0 R /MediaBox [0 0 ${pw} ${ph}] /Resources << /XObject << /Im0 4 0 R >> >> /Contents 5 0 R >>`);
    offsets[4] = len;
    push(`4 0 obj\n<< /Type /XObject /Subtype /Image /Width ${W} /Height ${H} /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length ${jpg.length} >>\nstream\n`);
    push(jpg); push('\nendstream\nendobj\n');
    const content = `q ${iw.toFixed(2)} 0 0 ${ih} ${((pw - iw) / 2).toFixed(2)} 20 cm /Im0 Do Q`;
    obj(5, `<< /Length ${content.length} >>\nstream\n${content}\nendstream`);
    const xref = len;
    push('xref\n0 6\n0000000000 65535 f \n' + [1, 2, 3, 4, 5].map((n) => String(offsets[n]).padStart(10, '0') + ' 00000 n \n').join(''));
    push(`trailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n${xref}\n%%EOF`);
    save(new Blob(parts, { type: 'application/pdf' }), `poukaz-${d.code}.pdf`);
  }

  function print() {
    let img = document.querySelector('.pk-print');
    if (!img) {
      img = document.createElement('img');
      img.className = 'pk-print'; img.alt = '';
      document.body.append(img);
    }
    img.onload = () => window.print();
    img.src = canvas.toDataURL('image/png');
  }

  const logo = new Image();
  const ready = new Promise((res) => { logo.onload = () => res(logo); logo.onerror = () => res(null); });
  logo.src = d.logo;
  const fonts = document.fonts ? Promise.all([
    document.fonts.load(`58px ${serif}`, 'Žluťoučký'), document.fonts.load(`italic 58px ${serif}`, 'Žluťoučký'), document.fonts.load(`31px ${sans}`, 'Žluťoučký'),
  ]).catch(() => {}) : Promise.resolve();
  Promise.all([ready, fonts]).then(([im]) => draw(im));

  box.querySelector('[data-pk-pdf]').addEventListener('click', pdf);
  box.querySelector('[data-pk-png]').addEventListener('click', () => canvas.toBlob((b) => save(b, `poukaz-${d.code}.png`)));
  box.querySelector('[data-pk-print]').addEventListener('click', print);
})();
