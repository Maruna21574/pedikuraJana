(() => {
  'use strict';
  const root = document.documentElement;
  root.classList.add('js');

  const $  = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => [...c.querySelectorAll(s)];
  const fine = window.matchMedia('(hover: hover) and (min-width: 1101px)').matches;
  const calm = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Hlavička: scroll + mobilní menu ---------- */
  const header = $('.site-header');
  const burger = $('.burger');
  const onScroll = () => header.classList.toggle('is-scrolled', window.scrollY > 24);
  onScroll();
  window.addEventListener('scroll', onScroll, { passive: true });

  const setMenu = (open) => {
    header.classList.toggle('is-open', open);
    burger.setAttribute('aria-expanded', String(open));
    burger.setAttribute('aria-label', open ? 'Zavřít menu' : 'Otevřít menu');
    document.body.style.overflow = open ? 'hidden' : '';
    if (!open) header.querySelectorAll('.has-sub').forEach((li) => {
      li.classList.remove('is-open');
      li.querySelector('.sub-toggle')?.setAttribute('aria-expanded', 'false');
    });
  };
  burger.addEventListener('click', () => setMenu(burger.getAttribute('aria-expanded') !== 'true'));
  $$('.nav a').forEach((a) => a.addEventListener('click', () => setMenu(false)));
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') setMenu(false); });
  window.matchMedia('(min-width: 821px)').addEventListener('change', () => setMenu(false));

  /* ---------- Rozbalovací nabídka v menu ---------- */
  const subs = $$('.has-sub');
  const closeSubs = (except) => subs.forEach((li) => {
    if (li === except) return;
    li.classList.remove('is-open');
    $('.sub-toggle', li).setAttribute('aria-expanded', 'false');
  });
  subs.forEach((li) => {
    const btn = $('.sub-toggle', li);
    btn.addEventListener('click', (e) => {
      e.stopPropagation();
      const open = !li.classList.contains('is-open');
      closeSubs(li);
      li.classList.toggle('is-open', open);
      btn.setAttribute('aria-expanded', String(open));
    });
  });
  document.addEventListener('click', () => closeSubs());
  document.addEventListener('keydown', (e) => { if (e.key === 'Escape') closeSubs(); });

  /* ---------- Reveal při scrollu ---------- */
  const targets = $$('.reveal, .wipe');
  if ('IntersectionObserver' in window) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((en) => {
        if (en.isIntersecting) { en.target.classList.add('is-visible'); io.unobserve(en.target); }
      });
    }, { threshold: 0.1, rootMargin: '0px 0px -40px 0px' });
    targets.forEach((el) => io.observe(el));
  } else {
    targets.forEach((el) => el.classList.add('is-visible'));
  }

  /* ---------- Jemný parallax fotky v hero ---------- */
  const par = $('[data-parallax]');
  if (par && !calm) {
    let ticking = false;
    const run = () => {
      const y = Math.min(window.scrollY, 900);
      par.style.transform = `translate3d(0, ${-y * 0.07}px, 0)`;
      ticking = false;
    };
    window.addEventListener('scroll', () => { if (!ticking) { ticking = true; requestAnimationFrame(run); } }, { passive: true });
  }

  /* ---------- Rejstřík služeb: náhled fotky u kurzoru ---------- */
  const pv = $('#preview');
  if (pv && fine && !calm) {
    const pvImg = $('img', pv);
    let tx = 0, ty = 0, x = 0, y = 0, raf = null;
    const loop = () => {
      x += (tx - x) * 0.16; y += (ty - y) * 0.16;
      pv.style.transform = `translate3d(${x}px, ${y}px, 0)`;
      raf = pv.classList.contains('is-on') || Math.abs(tx - x) > 0.5 ? requestAnimationFrame(loop) : null;
    };
    $$('[data-preview]').forEach((row) => {
      row.addEventListener('mouseenter', (e) => {
        pvImg.src = row.dataset.preview;
        tx = x = e.clientX + 36; ty = y = e.clientY - 150;
        pv.classList.add('is-on');
        if (!raf) raf = requestAnimationFrame(loop);
      });
      row.addEventListener('mousemove', (e) => { tx = e.clientX + 36; ty = e.clientY - 150; });
      row.addEventListener('mouseleave', () => pv.classList.remove('is-on'));
    });
  }

  /* ---------- Posuvník před / po ---------- */
  $$('[data-compare]').forEach((fig) => {
    const stage = $('.compare__stage', fig);
    const range = $('.compare__range', fig);
    const set = (v) => stage.style.setProperty('--pos', `${v}%`);
    range.addEventListener('input', () => set(range.value));
    set(range.value);
  });

  // posuvník se při prvním zobrazení sám pohne, aby bylo jasné, že se s ním dá hýbat
  if (!calm && 'IntersectionObserver' in window) {
    const peek = new IntersectionObserver((entries) => entries.forEach((en) => {
      if (!en.isIntersecting) return;
      peek.unobserve(en.target);
      const stage = $('.compare__stage', en.target);
      const range = $('.compare__range', en.target);
      const from = +range.value;
      let touched = false, t0 = null;
      range.addEventListener('pointerdown', () => { touched = true; }, { once: true });
      range.addEventListener('keydown', () => { touched = true; }, { once: true });
      const frame = (t) => {
        if (touched) return;
        t0 ??= t + 500;
        const k = Math.min(1, Math.max(0, (t - t0) / 2200));
        const v = from + Math.sin(k * Math.PI * 2) * 22 * (1 - k * 0.35);
        range.value = k < 1 ? v : from;
        stage.style.setProperty('--pos', `${range.value}%`);
        if (k < 1) requestAnimationFrame(frame);
      };
      requestAnimationFrame(frame);
    }), { threshold: 0.6 });
    $$('[data-compare]').forEach((fig) => peek.observe(fig));
  }

  /* ---------- Filtr proměn ---------- */
  const tabs = $$('.tabs__btn');
  if (tabs.length) {
    const items = $$('[data-cat]');
    tabs.forEach((btn) => btn.addEventListener('click', () => {
      tabs.forEach((b) => b.classList.toggle('is-active', b === btn));
      const f = btn.dataset.filter;
      items.forEach((it) => { it.hidden = !(f === 'vse' || it.dataset.cat === f); });
    }));
  }

  /* ---------- Video: načte se až po kliknutí ---------- */
  $$('[data-video]').forEach((frame) => {
    $('.video__play', frame).addEventListener('click', () => {
      const v = document.createElement('video');
      v.src = frame.dataset.src;
      v.controls = true; v.autoplay = true; v.playsInline = true;
      v.setAttribute('playsinline', '');
      frame.style.height = frame.offsetHeight + 'px';
      v.style.height = '100%'; v.style.objectFit = 'cover';
      frame.replaceChildren(v);
      v.play().catch(() => {});
    });
  });

  /* ---------- Galerie: tlačítko „fotky“ a video v okně ---------- */
  $$('[data-open-photos]').forEach((b) => b.addEventListener('click', () => {
    b.closest('.case').querySelector('[data-gallery] a').click();
  }));
  const vm = $('[data-vmodal]');
  if (vm) {
    const player = $('video', vm);
    $$('[data-play]').forEach((b) => b.addEventListener('click', () => {
      player.src = b.dataset.play;
      vm.showModal();
      player.play().catch(() => {});
    }));
    $('.vmodal__close', vm).addEventListener('click', () => vm.close());
    vm.addEventListener('click', (e) => { if (e.target === vm) vm.close(); });
    vm.addEventListener('close', () => { player.pause(); player.removeAttribute('src'); player.load(); });
  }

  /* ---------- Porovnání pedikúr: na mobilu dvě záložky místo dvou sloupců pod sebou ---------- */
  $$('.pvs').forEach((box) => {
    const cols = $$('.pvs__col', box);
    const wrap = $('.pvs__cols', box);
    if (cols.length !== 2 || !wrap) return;
    const bar = document.createElement('div');
    bar.className = 'pvs__tabs';
    const short = ['Základní', 'Rozšířená'];
    const pick = (n) => {
      cols.forEach((c, i) => c.classList.toggle('is-off', i !== n));
      [...bar.children].forEach((b, i) => b.setAttribute('aria-pressed', String(i === n)));
    };
    short.forEach((label, i) => {
      const b = document.createElement('button');
      b.type = 'button';
      b.textContent = label;
      b.addEventListener('click', () => pick(i));
      bar.append(b);
    });
    wrap.before(bar);
    pick(0);
  });

  /* ---------- Mapa: načte se až po kliknutí ---------- */
  $$('[data-map]').forEach((map) => {
    $('button', map).addEventListener('click', () => {
      // Kliknutí na „Zobrazit mapu“ je výslovný souhlas s externím obsahem
      if (!(readConsent() || {}).functional) writeConsent(true);
      const f = document.createElement('iframe');
      f.src = map.dataset.src;
      f.title = 'Mapa – Náměstí Míru 336, Litvínov';
      f.loading = 'lazy';
      f.referrerPolicy = 'no-referrer';
      map.replaceChildren(f);
    });
  });

  /* ---------- Lightbox ---------- */
  const lb = $('#lightbox');
  const lbImg = $('.lightbox__img', lb);
  let group = [], idx = 0, lastFocus = null;

  const show = (i) => {
    idx = (i + group.length) % group.length;
    const a = group[idx];
    lbImg.src = a.href;
    lbImg.alt = $('img', a)?.alt || '';
    const multi = group.length > 1;
    $('.lightbox__nav--prev', lb).hidden = !multi;
    $('.lightbox__nav--next', lb).hidden = !multi;
  };
  const open = (links, i) => {
    group = links; lastFocus = document.activeElement;
    lb.hidden = false; document.body.style.overflow = 'hidden';
    show(i); $('.lightbox__close', lb).focus();
  };
  const close = () => {
    lb.hidden = true; lbImg.src = ''; document.body.style.overflow = '';
    lastFocus?.focus();
  };

  $$('[data-gallery]').forEach((g) => {
    const all = g.matches('a') ? [g] : $$('a', g);
    all.forEach((a) => a.addEventListener('click', (e) => {
      e.preventDefault();
      const own = all.filter((x) => !x.closest('[hidden]'));
      open(own, own.indexOf(a));
    }));
  });
  $('.lightbox__close', lb).addEventListener('click', close);
  $('.lightbox__nav--prev', lb).addEventListener('click', () => show(idx - 1));
  $('.lightbox__nav--next', lb).addEventListener('click', () => show(idx + 1));
  lb.addEventListener('click', (e) => { if (e.target === lb) close(); });
  document.addEventListener('keydown', (e) => {
    if (lb.hidden) return;
    if (e.key === 'Escape') close();
    if (e.key === 'ArrowLeft') show(idx - 1);
    if (e.key === 'ArrowRight') show(idx + 1);
  });

  /* ---------- Cookie lišta (styl CookieYes) ---------- */
  const CC_NAME = 'jana_consent';
  function readConsent() {
    try {
      const m = document.cookie.split('; ').find((c) => c.startsWith(CC_NAME + '='));
      return m ? JSON.parse(decodeURIComponent(m.slice(CC_NAME.length + 1))) : null;
    } catch (e) { return null; }
  }
  function writeConsent(functional) {
    const val = encodeURIComponent(JSON.stringify({ v: 1, necessary: true, functional: !!functional }));
    const secure = location.protocol === 'https:' ? '; Secure' : '';
    document.cookie = `${CC_NAME}=${val}; Max-Age=${60 * 60 * 24 * 182}; Path=/; SameSite=Lax${secure}`;
  }

  const ccBanner = $('#cc-banner');
  const ccModal = $('#cc-modal');
  const ccRevisit = $('#cc-revisit');
  const ccFunc = $('#cc-functional');
  let ccFocus = null;

  if (ccBanner && ccModal && ccRevisit) {
    const showBanner = () => { ccBanner.hidden = false; ccRevisit.hidden = true; };
    const closeModal = () => {
      ccModal.hidden = true;
      document.body.style.overflow = '';
      if (ccFocus) ccFocus.focus();
    };
    const openModal = (trigger) => {
      ccFocus = trigger || null;
      if (ccFunc) ccFunc.checked = !!(readConsent() || {}).functional;
      ccModal.hidden = false;
      document.body.style.overflow = 'hidden';
      $('.cc-modal__close', ccModal).focus();
    };
    const decide = (functional) => {
      writeConsent(functional);
      ccBanner.hidden = true;
      ccRevisit.hidden = false;
      if (!ccModal.hidden) closeModal();
    };

    if (readConsent()) ccRevisit.hidden = false; else showBanner();

    document.addEventListener('click', (e) => {
      const b = e.target.closest('[data-cc]');
      if (!b) return;
      switch (b.dataset.cc) {
        case 'accept': decide(true); break;
        case 'reject': decide(false); break;
        case 'save': decide(ccFunc.checked); break;
        case 'customize': openModal(b); break;
        case 'close': closeModal(); break;
      }
    });
    ccModal.addEventListener('click', (e) => { if (e.target === ccModal) closeModal(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !ccModal.hidden) closeModal(); });
  }

  /* ---------- Vlastní výběr data (nahrazuje <input type="date">) ---------- */
  $$('input[type="date"]').forEach((native) => {
    const MONTHS = ['Leden', 'Únor', 'Březen', 'Duben', 'Květen', 'Červen', 'Červenec', 'Srpen', 'Září', 'Říjen', 'Listopad', 'Prosinec'];
    const DAYS = ['Po', 'Út', 'St', 'Čt', 'Pá', 'So', 'Ne'];
    const iso = (d) => `${d.getFullYear()}-${String(d.getMonth() + 1).padStart(2, '0')}-${String(d.getDate()).padStart(2, '0')}`;
    const parse = (v) => { const m = /^(\d{4})-(\d{2})-(\d{2})$/.exec(v || ''); return m ? new Date(+m[1], +m[2] - 1, +m[3]) : null; };
    const fmt = (d) => `${d.getDate()}. ${d.getMonth() + 1}. ${d.getFullYear()}`;

    const min = parse(native.min) || new Date(new Date().setHours(0, 0, 0, 0));
    const max = parse(native.max);
    let selected = parse(native.value);
    let view = new Date((selected || min).getFullYear(), (selected || min).getMonth(), 1);

    // Skrytý input nese hodnotu pro odeslání, viditelný je jen textové pole
    const hidden = document.createElement('input');
    hidden.type = 'hidden';
    hidden.name = native.name;
    hidden.value = selected ? iso(selected) : '';
    native.removeAttribute('name');
    native.type = 'text';
    native.readOnly = true;
    native.value = selected ? fmt(selected) : '';
    native.placeholder = 'Vyberte den';
    native.autocomplete = 'off';
    native.classList.add('dp__input');
    native.setAttribute('aria-haspopup', 'dialog');

    const wrap = document.createElement('div');
    wrap.className = 'dp';
    native.parentNode.insertBefore(wrap, native);
    wrap.append(native, hidden);

    const pop = document.createElement('div');
    pop.className = 'dp__pop';
    pop.setAttribute('role', 'dialog');
    pop.setAttribute('aria-label', 'Výběr data');
    pop.hidden = true;
    wrap.append(pop);

    const sameDay = (a, b) => a && b && a.getTime() === b.getTime();
    const today = new Date(new Date().setHours(0, 0, 0, 0));

    const render = () => {
      const y = view.getFullYear(), m = view.getMonth();
      const first = (new Date(y, m, 1).getDay() + 6) % 7;
      const count = new Date(y, m + 1, 0).getDate();
      const can = (n) => {
        const t = new Date(y, m + n, 1);
        return new Date(t.getFullYear(), t.getMonth() + 1, 0) >= min && (!max || t <= max);
      };
      let cells = '';
      for (let i = 0; i < first; i++) cells += '<span></span>';
      for (let d = 1; d <= count; d++) {
        const date = new Date(y, m, d);
        const off = date < min || (max && date > max);
        const cls = ['dp__day', sameDay(date, selected) ? 'is-selected' : '', sameDay(date, today) ? 'is-today' : '', (date.getDay() % 6 === 0) ? 'is-weekend' : ''].join(' ').trim();
        cells += `<button type="button" class="${cls}" data-d="${iso(date)}"${off ? ' disabled' : ''}>${d}</button>`;
      }
      pop.innerHTML = `
        <div class="dp__head">
          <span class="dp__navs">
            <button type="button" class="dp__nav" data-nav="-12" aria-label="Předchozí rok"${can(-12) ? '' : ' disabled'}>«</button>
            <button type="button" class="dp__nav" data-nav="-1" aria-label="Předchozí měsíc"${can(-1) ? '' : ' disabled'}>‹</button>
          </span>
          <strong>${MONTHS[m]} ${y}</strong>
          <span class="dp__navs">
            <button type="button" class="dp__nav" data-nav="1" aria-label="Další měsíc"${can(1) ? '' : ' disabled'}>›</button>
            <button type="button" class="dp__nav" data-nav="12" aria-label="Další rok"${can(12) ? '' : ' disabled'}>»</button>
          </span>
        </div>
        <div class="dp__week">${DAYS.map((d) => `<span>${d}</span>`).join('')}</div>
        <div class="dp__grid">${cells}</div>`;
    };

    const close = () => { pop.hidden = true; native.setAttribute('aria-expanded', 'false'); };
    const open = () => { render(); pop.hidden = false; native.setAttribute('aria-expanded', 'true'); };

    native.addEventListener('click', () => (pop.hidden ? open() : close()));
    native.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ' || e.key === 'ArrowDown') { e.preventDefault(); open(); }
    });
    pop.addEventListener('click', (e) => {
      e.stopPropagation(); // překreslení odstraní kliknuté tlačítko, nesmí se to brát jako klik mimo
      const nav = e.target.closest('[data-nav]');
      const day = e.target.closest('[data-d]');
      if (nav) {
        view = new Date(view.getFullYear(), view.getMonth() + Number(nav.dataset.nav), 1);
        render();
      } else if (day) {
        selected = parse(day.dataset.d);
        hidden.value = day.dataset.d;
        native.value = fmt(selected);
        native.closest('.field')?.classList.remove('has-error');
        close();
        native.focus();
      }
    });
    document.addEventListener('click', (e) => { if (!wrap.contains(e.target)) close(); });
    document.addEventListener('keydown', (e) => { if (e.key === 'Escape' && !pop.hidden) { close(); native.focus(); } });
  });

  // ---------- Slider recenzí ----------
  document.querySelectorAll('[data-reviews]').forEach((box) => {
    const track = box.querySelector('.reviews__track');
    const prev = box.querySelector('[data-prev]');
    const next = box.querySelector('[data-next]');
    if (!track || !prev || !next) return;
    const step = () => (track.querySelector('.review')?.getBoundingClientRect().width || 300) + 19;
    const update = () => {
      prev.disabled = track.scrollLeft <= 4;
      next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
    };
    prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
    next.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    update();
  });

  // ---------- 3D efekty (náklon kariet, jemné prvky v pozadí) ----------
  const finePtr = matchMedia('(hover: hover) and (pointer: fine)').matches;
  const calmMotion = matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (finePtr && !calmMotion) {
    document.querySelectorAll('.card, .gslider__slide, .review, .panel, .d-hero__media img, .sheet, .flow li, .pager a').forEach((el) => {
      el.classList.add('tilt');
      el.addEventListener('pointermove', (e) => {
        const r = el.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5;
        const y = (e.clientY - r.top) / r.height - 0.5;
        el.style.transition = 'transform .12s ease-out, box-shadow .5s';
        el.style.transform = `perspective(900px) rotateX(${(-y * 7).toFixed(2)}deg) rotateY(${(x * 9).toFixed(2)}deg) translateZ(8px)`;
        el.style.setProperty('--gx', `${(x + 0.5) * 100}%`);
        el.style.setProperty('--gy', `${(y + 0.5) * 100}%`);
      });
      el.addEventListener('pointerleave', () => {
        el.style.transition = 'transform .6s cubic-bezier(0.22, 0.8, 0.24, 1), box-shadow .5s';
        el.style.transform = '';
      });
    });
  }

  // ---------- Jemné plovoucí 3D prvky v pozadí sekcí ----------
  {
    const secs = [...document.querySelectorAll('.section--sand, .section--white, .process-sec, .cta, .d-hero, .d-panel')];
    const decos = [];
    const add = (sec, kind, tone, css, depth, k) => {
      const o = document.createElement('span');
      o.className = `deco deco--${kind} deco--${tone}`;
      o.setAttribute('aria-hidden', 'true');
      const rnd = (n) => (Math.random() * n).toFixed(1);
      o.style.cssText = `${css};--dp:${depth};--ad:${(8 + Math.random() * 7).toFixed(1)}s;--ao:-${rnd(9)}s`;
      sec.append(o);
      decos.push({ o, sec, k });
    };
    // [strana, top %, velikost px, hloubka]
    const BIG = [['r', 6, 150, 60], ['l', 54, 130, 44], ['r', 44, 180, 70], ['l', 4, 120, 48], ['r', 72, 110, 36], ['l', 76, 150, 54]];
    secs.forEach((sec, si) => {
      sec.classList.add('has-orbs');
      const kinds = ['orb', 'ring', 'pebble', 'orb', 'ring', 'pebble'];
      for (let n = 0; n < 1; n++) {
        const [side0, top, size, depth] = BIG[(si * 2 + n) % BIG.length];
        const side = (si + n) % 2 ? side0 : (side0 === 'l' ? 'r' : 'l');
        const kind = kinds[(si + n * 2) % kinds.length];
        const w = kind === 'pebble' ? size * 1.3 : size;
        add(sec, kind, (si + n) % 2 ? 'a' : 'b', `${side === 'l' ? 'left' : 'right'}:${-w * 0.18}px;top:${top}%;width:${w}px;height:${size}px`, depth, size / 700 + 0.05);
      }
      // malé bublinky, které pomalu krouží
      for (let n = 0; n < 1; n++) {
        const sz = 26 + ((si * 7 + n * 11) % 5) * 9;
        const left = (si + n) % 2 === 0;
        add(sec, 'bubble', n % 2 ? 'a' : 'b',
          `${left ? 'left' : 'right'}:${3 + ((si * 5 + n * 13) % 22)}%;top:${12 + ((si * 17 + n * 29) % 70)}%;width:${sz}px;height:${sz}px`,
          70 + n * 14, 0.14 + n * 0.05);
      }
    });

    let tick = false;
    const paint = () => {
      tick = false;
      const vh = innerHeight;
      decos.forEach(({ o, sec, k }) => {
        const r = sec.getBoundingClientRect();
        if (r.bottom < -120 || r.top > vh + 120) return;
        const off = (r.top + r.height / 2 - vh / 2);
        // paralaxa nesmí vytlačit prvek mimo jeho sekci (overflow ho tam ořízne)
        const pad = 28;
        const lo = -o.offsetTop + pad;
        const hi = sec.clientHeight - o.offsetTop - o.offsetHeight - pad;
        const oy = hi > lo ? Math.max(lo, Math.min(hi, off * -k)) : 0;
        o.style.setProperty('--oy', `${oy.toFixed(1)}px`);
        o.style.setProperty('--rot', `${(off * 0.06).toFixed(1)}deg`);
      });
    };
    addEventListener('scroll', () => { if (!tick) { tick = true; requestAnimationFrame(paint); } }, { passive: true });
    addEventListener('resize', paint);
    paint();

    if (matchMedia('(hover: hover) and (pointer: fine)').matches && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
      let raf = 0;
      addEventListener('pointermove', (e) => {
        if (raf) return;
        raf = requestAnimationFrame(() => {
          raf = 0;
          root.style.setProperty('--px', (e.clientX / innerWidth - 0.5).toFixed(3));
          root.style.setProperty('--py', (e.clientY / innerHeight - 0.5).toFixed(3));
        });
      }, { passive: true });
    }
  }

  // ---------- Slider galerie ----------
  document.querySelectorAll('[data-gslider]').forEach((box) => {
    const track = box.querySelector('.gslider__track');
    const prev = box.querySelector('[data-prev]');
    const next = box.querySelector('[data-next]');
    const bar = box.querySelector('[data-gprogress]');
    const step = () => (track.querySelector('.gslider__slide')?.getBoundingClientRect().width || 300) + 19;
    const update = () => {
      const max = track.scrollWidth - track.clientWidth;
      const w = Math.min(100, (track.clientWidth / track.scrollWidth) * 100);
      bar.style.width = w + '%';
      bar.style.marginLeft = (max > 0 ? (track.scrollLeft / max) * (100 - w) : 0) + '%';
      prev.disabled = track.scrollLeft <= 4;
      next.disabled = track.scrollLeft >= max - 4;
    };
    prev.addEventListener('click', () => track.scrollBy({ left: -step(), behavior: 'smooth' }));
    next.addEventListener('click', () => track.scrollBy({ left: step(), behavior: 'smooth' }));
    track.addEventListener('scroll', update, { passive: true });
    window.addEventListener('resize', update);
    track.querySelectorAll('img').forEach((im) => im.addEventListener('load', update));
    // tažení myší
    let down = false, sx = 0, sl = 0, moved = false;
    track.addEventListener('pointerdown', (e) => {
      if (e.pointerType !== 'mouse') return;
      down = true; moved = false; sx = e.clientX; sl = track.scrollLeft;
    });
    window.addEventListener('pointermove', (e) => {
      if (!down) return;
      const dx = e.clientX - sx;
      if (!moved && Math.abs(dx) > 5) { moved = true; track.classList.add('is-drag'); }
      if (moved) track.scrollLeft = sl - dx;
    });
    track.addEventListener('click', (e) => {
      if (moved) { e.stopImmediatePropagation(); e.preventDefault(); moved = false; }
    }, true);
    window.addEventListener('pointerup', () => {
      if (!down) return;
      down = false;
      if (moved) {
        const w = step();
        track.classList.remove('is-drag');
        track.scrollTo({ left: Math.round(track.scrollLeft / w) * w, behavior: 'smooth' });
      }
    });
    update();
  });

  // ---------- Dárkový poukaz: konfigurátor ----------
  document.querySelectorAll('[data-voucher]').forEach((root) => {
    const q = (sel) => root.querySelector(sel);
    const card = q('[data-v-card]');
    const stage = q('[data-v-stage]');
    const out = (k) => q(`[data-v-out="${k}"]`);
    const form = q('[data-v-form]');
    const to = q('#v-to'), from = q('#v-from'), msg = q('#v-msg'), custom = q('#v-custom');
    const customWrap = q('[data-v-custom]');
    const status = q('[data-v-status]');
    const checked = (name) => form.querySelector(`input[name="${name}"]:checked`);
    const money = (n) => `${n.toLocaleString('cs-CZ').replace(/\s/g, ' ')} Kč`;

    const amount = () => {
      const v = checked('amt').value;
      return v === 'custom' ? Math.round(Number(custom.value) || 0) : Number(v);
    };
    const data = () => ({
      amount: amount(),
      to: to.value.trim(),
      from: from.value.trim(),
      msg: msg.value.trim(),
    });

    const render = () => {
      const t = data();
      out('amount').textContent = t.amount >= 100 ? money(t.amount) : '—';
      out('to').textContent = t.to ? `Pro: ${t.to}` : 'Pro vás';
      out('msg').textContent = t.msg || 'Chvíle péče a odpočinku jen pro vás.';
      out('from').textContent = t.from ? `— ${t.from}` : '';
      q('[data-v-count]').textContent = msg.value.length;
      card.dataset.theme = checked('theme').value;
      customWrap.hidden = checked('amt').value !== 'custom';
    };

    const applyOccasion = () => {
      const v = checked('occ').value;
      if (v) msg.value = v;
    };
    if (msg.value) form.querySelector('input[name="occ"][value=""]').checked = true;

    let flipped = false;
    const flip = (back) => {
      flipped = back;
      card.style.setProperty('--flip', back ? '180deg' : '0deg');
      q('[data-v-flip]').setAttribute('aria-pressed', String(back));
    };

    form.addEventListener('input', (e) => {
      if (e.target.name === 'occ') applyOccasion();
      if (e.target === msg) form.querySelector('input[name="occ"][value=""]').checked = true;
      if (e.target.name === 'amt' && e.target.value === 'custom') custom.focus();
      render();
    });
    form.addEventListener('focusin', (e) => {
      if (e.target === msg || e.target === from) flip(true);
      else if (e.target === to || e.target === custom) flip(false);
    });
    q('[data-v-flip]').addEventListener('click', () => flip(!flipped));

    // náklon podle myši
    if (matchMedia('(hover: hover) and (pointer: fine)').matches && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
      stage.addEventListener('pointermove', (e) => {
        const r = stage.getBoundingClientRect();
        const x = (e.clientX - r.left) / r.width - 0.5;
        const y = (e.clientY - r.top) / r.height - 0.5;
        card.classList.add('is-moving');
        card.style.setProperty('--ry', `${(x * 26).toFixed(1)}deg`);
        card.style.setProperty('--rx', `${(-y * 20).toFixed(1)}deg`);
        card.querySelectorAll('.vface').forEach((f) => {
          f.style.setProperty('--gx', `${(x + 0.5) * 100}%`);
          f.style.setProperty('--gy', `${(y + 0.5) * 100}%`);
        });
      });
      stage.addEventListener('pointerleave', () => {
        card.classList.remove('is-moving');
        card.style.removeProperty('--ry');
        card.style.removeProperty('--rx');
      });
    }

    form.addEventListener('submit', (e) => {
      if (amount() < 100) {
        e.preventDefault();
        status.textContent = 'Zadejte prosím hodnotu poukazu, alespoň 100 Kč.';
        (custom.offsetParent ? custom : form.querySelector('input[name="amt"]')).focus();
      }
    });
    if (msg.value) form.querySelector('input[name="occ"][value=""]').checked = true;

    applyOccasion();
    render();
  });
})();
