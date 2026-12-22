// Top Gear Performance. Plain script for the motion and gauges; the site works without it.
const calm = matchMedia('(prefers-reduced-motion: reduce)').matches;

// Reveal once, in reading order. Charts animate from the same trigger.
(() => {
  const els = [...document.querySelectorAll('[data-reveal]')];
  const seen = new Map();
  els.forEach((el) => {
    const n = seen.get(el.parentElement) || 0;
    seen.set(el.parentElement, n + 1);
    el.style.setProperty('--i', Math.min(n, 7));
  });
  const count = (el) => {
    if (el.dataset.done) return;
    el.dataset.done = 1;
    const to = +el.dataset.count;
    if (calm) { el.textContent = to; return; }
    const t0 = performance.now();
    const tick = (t) => {
      const p = Math.min(1, (t - t0) / 1300);
      el.textContent = Math.round(to * (1 - Math.pow(1 - p, 4)));
      if (p < 1) requestAnimationFrame(tick);
    };
    requestAnimationFrame(tick);
  };
  const show = (el) => { el.classList.add('is-in'); el.querySelectorAll('[data-count]').forEach(count); };
  if (!('IntersectionObserver' in window)) { els.forEach(show); return; }
  const io = new IntersectionObserver((entries) => {
    entries.forEach((e) => { if (e.isIntersecting) { show(e.target); io.unobserve(e.target); } });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.05 });
  els.forEach((el) => io.observe(el));
})();

// Fit the huge words to the page width.
(() => {
  const fit = () => {
    const ruler = document.createElement('div');
    ruler.className = 'wrap';
    document.body.appendChild(ruler);
    const margin = parseFloat(getComputedStyle(ruler).paddingLeft);
    ruler.remove();
    document.querySelectorAll('[data-fit]').forEach((el) => {
      const box = el.parentElement;
      const cs = getComputedStyle(box);
      const pad = el.classList.contains('call__num') ? (parseFloat(cs.paddingLeft) + parseFloat(cs.marginLeft)) * 2 : (el.classList.contains('foot__word') ? margin * 4 : margin * 2);
      const avail = document.documentElement.clientWidth - pad;
      const slant = getComputedStyle(el).fontStyle === 'italic' ? 0.13 : 0;  // the italic pushes the cap tops right
      const probe = document.createElement('span');
      probe.style.cssText = 'position:absolute;visibility:hidden;white-space:nowrap';
      probe.textContent = el.textContent.trim();
      el.appendChild(probe);
      let size = 100;
      for (let i = 0; i < 3; i++) {
        probe.style.fontSize = size + 'px';
        const w = probe.offsetWidth;
        if (!w) break;
        size *= avail / (w + slant * size);
      }
      probe.remove();
      el.style.fontSize = Math.floor(size * 0.995 * 10) / 10 + 'px';
    });
    document.querySelectorAll('.banner').forEach((b) => {
      const w = b.querySelector('.word');
      if (w) b.style.setProperty('--word-h', w.offsetHeight + 'px');
    });
  };
  fit();
  if (document.fonts && document.fonts.ready) document.fonts.ready.then(fit);
  addEventListener('resize', fit);
})();

// The navbar turns solid once you leave the top of the page.
(() => {
  const bar = document.getElementById('bar');
  const nav = document.getElementById('nav');
  const menu = document.querySelector('.bar__menu');
  const set = () => bar.classList.toggle('is-stuck', scrollY > 40);
  addEventListener('scroll', set, { passive: true });
  set();
  if (nav && menu) {
    nav.addEventListener('show.bs.collapse', () => { menu.textContent = 'Close'; });
    nav.addEventListener('hide.bs.collapse', () => { menu.textContent = 'Menu'; });
  }
})();

// The gearbox. Each section is a gear: revs climb as you read it, then the box shifts up. The last section is top gear.
(() => {
  const hud = document.querySelector('.hud');
  if (!hud) return;
  const needle = hud.querySelector('.hud__needle');
  const gear = hud.querySelector('.hud__gear');
  const leds = [...document.querySelectorAll('.leds i')];
  const secs = [...document.querySelectorAll('[data-gear]')];
  let last = -1, queued = false;
  const paint = () => {
    queued = false;
    const mid = scrollY + innerHeight * 0.55;
    let idx = 0;
    secs.forEach((s, i) => { if (s.getBoundingClientRect().top + scrollY <= mid) idx = i; });
    const s = secs[idx];
    const top = s.getBoundingClientRect().top + scrollY;
    const p = Math.min(1, Math.max(0, (mid - top) / (s.offsetHeight || 1)));
    const atEnd = scrollY + innerHeight >= document.documentElement.scrollHeight - 40;
    const g = atEnd ? secs.length - 1 : idx;
    needle.style.transform = `rotate(${-125 + (atEnd ? 1 : 0.2 + p * 0.8) * 250}deg)`;
    const isTop = g === secs.length - 1;
    if (g !== last) {
      gear.textContent = isTop ? 'TOP' : String(g + 1);
      hud.setAttribute('aria-label', isTop ? 'Top gear. Back to the top of the page' : `Gear ${g + 1}. Shift up to the next section`);
      hud.classList.toggle('top', isTop);
      if (last !== -1 && !calm) { hud.classList.add('shift'); setTimeout(() => hud.classList.remove('shift'), 350); }
      last = g;
    }
    const total = document.documentElement.scrollHeight - innerHeight;
    const lit = Math.round((total > 0 ? scrollY / total : 0) * leds.length);
    leds.forEach((l, i) => l.classList.toggle('on', i < lit));
  };
  addEventListener('scroll', () => { if (!queued) { queued = true; requestAnimationFrame(paint); } }, { passive: true });
  addEventListener('resize', paint);
  hud.addEventListener('click', () => {
    const next = secs.find((s) => s.getBoundingClientRect().top > 120);
    if (!next || scrollY + innerHeight >= document.documentElement.scrollHeight - 40) scrollTo({ top: 0 }); else next.scrollIntoView();
  });
  paint();
})();

// The big word gives a little as the banner leaves.
(() => {
  if (calm) return;
  const w = document.querySelector('.word__in');
  if (!w) return;
  addEventListener('scroll', () => {
    w.style.transform = `scale(${1 - Math.min(1, scrollY / innerHeight) * 0.05})`;
  }, { passive: true });
})();

// Rev console: every answer revs the needle. The form itself is sent by whatsapp.php.
(() => {
  const form = document.querySelector('[data-jobcard]');
  if (!form) return;
  const out = form.querySelector('output');
  const needle = form.querySelector('.tach__needle');
  const status = form.querySelector('[data-status]');
  const num = form.querySelector('[data-rev]');
  const val = (n) => { const e = form.elements[n]; return e ? String(e.value || '').trim() : ''; };
  const update = () => {
    const make = val('make');
    if (out) out.textContent = make || 'Tap your make';
    const done = [make, val('model'), val('service'), val('name')].filter(Boolean).length;
    needle.style.transform = `rotate(${-125 + (done / 4) * 250}deg)`;
    num.textContent = done;
    status.textContent = done === 4 ? 'At the redline. Your message is ready to send.' : done === 0 ? 'Pick your make to start the engine.' : `${4 - done} more to the redline.`;
    status.classList.toggle('ready', done === 4);
    const picked = form.querySelector('input[name="make"]:checked');
    if (picked) form.elements.model.placeholder = picked.dataset.kind === 'bike' ? 'e.g. Super Duke, 2021' : 'e.g. X3, 2018';
  };
  form.addEventListener('input', update);
  form.addEventListener('change', update);
  update();
})();

// Work log: the photo and reel link follow the selected job.
(() => {
  const root = document.querySelector('[data-log]');
  if (!root) return;
  const img = root.querySelector('[data-log-img]');
  const reel = root.querySelector('[data-log-reel]');
  root.querySelectorAll('[data-bs-toggle="pill"]').forEach((t) => {
    t.addEventListener('shown.bs.tab', () => {
      img.src = t.dataset.img; img.alt = t.dataset.alt; img.style.setProperty('--focus', t.dataset.focus); reel.href = t.dataset.reel; reel.textContent = t.dataset.reelLabel || 'Watch the reel';
    });
  });
})();

// FAQ gearbox: opening a question shifts the gear, and the gears briefly spin up.
(() => {
  const box = document.querySelector('[data-gearbox]');
  if (!box) return;
  const acc = document.getElementById(box.dataset.gearbox);
  const items = [...acc.querySelectorAll('.accordion-collapse')];
  const num = box.querySelector('.gearbox__num');
  const rev = box.querySelector('.gearbox__rev');
  const spins = () => [...box.querySelectorAll('.spin')].flatMap((s) => s.getAnimations());
  let settle;
  const burst = () => {
    if (calm) return;
    spins().forEach((a) => a.updatePlaybackRate(6));
    clearTimeout(settle);
    settle = setTimeout(() => spins().forEach((a) => a.updatePlaybackRate(1)), 700);
  };
  acc.addEventListener('show.bs.collapse', (e) => {
    const n = items.indexOf(e.target) + 1;
    num.textContent = n;
    rev.style.strokeDashoffset = 100 - (n / items.length) * 100;
    burst();
  });
  // Rest the gears while they are off screen.
  if ('IntersectionObserver' in window) {
    new IntersectionObserver(([en]) => {
      spins().forEach((a) => { if (en.isIntersecting) a.play(); else a.pause(); });
    }).observe(box);
  }
})();

// Rest decorative gears while they are off screen.
(() => {
  if (!('IntersectionObserver' in window)) return;
  document.querySelectorAll('[data-spin-rest]').forEach((el) => {
    new IntersectionObserver(([en]) => {
      el.querySelectorAll('.spin').forEach((s) => s.getAnimations().forEach((a) => { if (en.isIntersecting) a.play(); else a.pause(); }));
    }).observe(el);
  });
})();

// Work log, last card: the WhatsApp message follows the car or superbike choice.
(() => {
  const card = document.querySelector('[data-next]');
  if (!card) return;
  const link = card.querySelector('.pill');
  card.addEventListener('change', (e) => { if (e.target.dataset.wa) link.href = e.target.dataset.wa; });
})();

// Rev console photo: show the chosen file's name, and warn early if it is too large.
document.querySelectorAll('.console__input').forEach((input) => {
  const box = input.nextElementSibling ? input.previousElementSibling : null;
  const label = input.parentElement.querySelector('.console__file');
  const text = label && label.querySelector('[data-file-name]');
  if (!label || !text) return;
  const empty = text.textContent;
  input.addEventListener('change', () => {
    const f = input.files && input.files[0];
    if (f && f.size > 12 * 1024 * 1024) { input.value = ''; text.textContent = 'That photo is over 12 MB. Please choose a smaller one.'; label.classList.remove('has-file'); return; }
    text.textContent = f ? f.name : empty;
    label.classList.toggle('has-file', !!f);
  });
});

