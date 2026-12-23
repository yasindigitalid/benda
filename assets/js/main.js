/* Benda – CV Berkah Nusantara Damai | vanilla JS, no dependencies */
(() => {
  'use strict';

  const $ = (sel, ctx = document) => ctx.querySelector(sel);
  const $$ = (sel, ctx = document) => Array.from(ctx.querySelectorAll(sel));
  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  /* ---------- Sticky header + back-to-top ---------- */
  const header = $('#site-header');
  const toTop = $('.to-top');
  const onScroll = () => {
    const y = window.scrollY;
    header.classList.toggle('is-scrolled', y > 24);
    if (toTop) toTop.hidden = y < 600;
  };
  window.addEventListener('scroll', onScroll, { passive: true });
  onScroll();
  toTop?.addEventListener('click', () => window.scrollTo({ top: 0, behavior: reduceMotion ? 'auto' : 'smooth' }));

  /* ---------- Mobile navigation ---------- */
  const nav = $('#primary-nav');
  const toggle = $('.nav-toggle');
  const setMenu = (open) => {
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
    nav.classList.toggle('is-open', open);
    header.classList.toggle('is-open', open);
    document.documentElement.classList.toggle('menu-open', open);
    // Everything behind the sheet is out of reach while it is open
    Array.from(document.body.children).forEach((el) => { if (el !== header) el.inert = open; });
    if (open) $('a', nav)?.focus({ preventScroll: true });
  };
  toggle.addEventListener('click', () => setMenu(toggle.getAttribute('aria-expanded') !== 'true'));
  $$('a', nav).forEach((a) => a.addEventListener('click', () => setMenu(false)));
  $('.nav-backdrop').addEventListener('click', () => setMenu(false));
  // Drag the sheet down to close it
  let dragFrom = null;
  let dragged = 0;
  nav.addEventListener('touchstart', (e) => {
    dragFrom = nav.classList.contains('is-open') && nav.scrollTop <= 0 ? e.touches[0].clientY : null;
    dragged = 0;
  }, { passive: true });
  nav.addEventListener('touchmove', (e) => {
    if (dragFrom === null) return;
    dragged = Math.max(0, e.touches[0].clientY - dragFrom);
    if (nav.scrollTop > 0) dragged = 0;
    nav.classList.toggle('is-dragging', dragged > 0);
    nav.style.transform = dragged ? `translateY(${dragged}px)` : '';
  }, { passive: true });
  const endDrag = () => {
    if (dragFrom === null) return;
    dragFrom = null;
    nav.classList.remove('is-dragging');
    nav.style.transform = '';
    if (dragged > 70) setMenu(false);
  };
  nav.addEventListener('touchend', endDrag);
  nav.addEventListener('touchcancel', endDrag);
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape' && nav.classList.contains('is-open')) {
      setMenu(false);
      toggle.focus({ preventScroll: true });
    }
  });
  window.matchMedia('(min-width: 1024px)').addEventListener('change', (e) => e.matches && setMenu(false));

  /* ---------- Active nav link on scroll ---------- */
  const links = $$('.nav__link');
  const sections = links.map((l) => $(l.getAttribute('href'))).filter(Boolean);
  let spyTick = false;
  const spy = () => {
    spyTick = false;
    const line = window.innerHeight * 0.35;
    let current = sections[0];
    sections.forEach((s) => { if (s.getBoundingClientRect().top <= line) current = s; });
    // At the very bottom, the last section is the active one.
    if (window.innerHeight + window.scrollY >= document.documentElement.scrollHeight - 4) current = sections[sections.length - 1];
    links.forEach((l) => {
      const active = current && l.getAttribute('href') === `#${current.id}`;
      l.classList.toggle('is-active', active);
      if (active) l.setAttribute('aria-current', 'true'); else l.removeAttribute('aria-current');
    });
  };
  if (sections.length) {
    window.addEventListener('scroll', () => {
      if (!spyTick) { spyTick = true; requestAnimationFrame(spy); }
    }, { passive: true });
    spy();
  }

  /* ---------- Scroll reveal ---------- */
  const revealItems = $$('[data-reveal]');
  if ('IntersectionObserver' in window && !reduceMotion) {
    const io = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) {
          entry.target.classList.remove('reveal-pending');
          io.unobserve(entry.target);
        }
      });
    }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

    revealItems.forEach((el) => {
      // Only hide what is still below the fold: no flash for visible content.
      if (el.getBoundingClientRect().top > window.innerHeight) {
        el.classList.add('reveal-pending');
        io.observe(el);
      }
    });
  }

  /* ---------- Stats count-up ---------- */
  const counters = $$('[data-count]');
  if (counters.length && 'IntersectionObserver' in window && !reduceMotion) {
    const run = (el) => {
      const target = parseInt(el.dataset.count, 10) || 0;
      // Years count from a nearby start so "2025" doesn't spin from zero.
      const from = target > 1000 ? target - 25 : 0;
      const t0 = performance.now();
      const tick = (now) => {
        const p = Math.min(1, (now - t0) / 1400);
        el.textContent = String(Math.round(from + (target - from) * (1 - Math.pow(1 - p, 3))));
        if (p < 1) requestAnimationFrame(tick);
      };
      requestAnimationFrame(tick);
    };
    const co = new IntersectionObserver((entries) => {
      entries.forEach((entry) => {
        if (entry.isIntersecting) { run(entry.target); co.unobserve(entry.target); }
      });
    }, { threshold: 0.6 });
    counters.forEach((el) => co.observe(el));
  }

  /* ---------- Sideways lists: arrow buttons, shown only while there is something to slide ---------- */
  $$('[data-slider]').forEach((box) => {
    const list = $(box.dataset.slider);
    const [prev, next] = $$('[data-slide]', box);
    const count = $('[data-slide-count]', box);
    // Cards per row in view (CSS --cols); 1 on phones, where the arrows move one card at a time
    const perView = () => parseInt(getComputedStyle(list).getPropertyValue('--cols'), 10) || 1;
    const visible = () => Array.from(list.children).filter((el) => el.offsetWidth);
    // Scroll position at which each visible item (or column of items) sits at the left edge of the list
    const stops = () => {
      const pad = parseFloat(getComputedStyle(list).scrollPaddingLeft) || 0;
      const base = list.getBoundingClientRect().left + pad - list.scrollLeft;
      return [...new Set(visible().map((el) => Math.round(el.getBoundingClientRect().left - base)))];
    };
    const update = () => {
      const cols = perView();
      list.classList.toggle('is-one-row', cols > 1 && visible().length <= cols);
      const max = list.scrollWidth - list.clientWidth;
      const scrolls = max > 4 && getComputedStyle(list).overflowX !== 'visible';
      box.classList.toggle('can-slide', scrolls);
      const atEnd = list.scrollLeft >= max - 4;
      prev.hidden = next.hidden = !scrolls;
      prev.disabled = list.scrollLeft <= 4;
      next.disabled = atEnd;
      if (count && scrolls) {
        const at = stops();
        const near = (i) => Math.abs(at[i] - list.scrollLeft);
        const now = atEnd ? at.length - 1 : at.reduce((best, _, i) => (near(i) < near(best) ? i : best), 0);
        const pages = Math.ceil(at.length / cols);
        count.textContent = `${Math.min(Math.ceil(now / cols) + 1, pages)} / ${pages}`;
      }
    };
    [prev, next].forEach((btn) => btn.addEventListener('click', () => {
      const here = list.scrollLeft;
      const cols = perView();
      const to = btn === next
        ? stops().filter((x) => x > here + 8)[cols - 1] ?? list.scrollWidth
        : stops().filter((x) => x < here - 8).slice(-cols)[0] ?? 0;
      list.scrollTo({ left: to, behavior: reduceMotion ? 'auto' : 'smooth' });
    }));
    let tick = false;
    const later = () => { if (!tick) { tick = true; requestAnimationFrame(() => { tick = false; update(); }); } };
    list.addEventListener('scroll', later, { passive: true });
    new ResizeObserver(later).observe(list);
    new MutationObserver(later).observe(list, { subtree: true, attributeFilter: ['class'] }); // filtered or "show all"
    update();
  });

  /* ---------- Services: search + category filter ---------- */
  const grid = $('#services-grid');
  if (grid) {
    const cards = $$('.service-card', grid);
    const chips = $$('.chip[data-filter]');
    const search = $('#service-search');
    const empty = $('#services-empty');
    const status = $('#services-status');
    const more = $('#services-more');
    const limit = parseInt(grid.dataset.limit, 10) || 0; // 0 = show all
    let expanded = false;
    let category = 'all';

    const normalize = (s) => s.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '');
    const index = cards.map((card) => normalize(card.textContent));

    const apply = () => {
      const q = search ? normalize(search.value.trim()) : '';
      // Searching looks through every service; otherwise only the first `limit` cards show.
      const max = limit && !expanded && !q ? limit : Infinity;
      let matches = 0;
      let shown = 0;
      cards.forEach((card, i) => {
        const match = (category === 'all' || card.dataset.category === category) && (!q || index[i].includes(q));
        if (match) matches += 1;
        const visible = match && matches <= max;
        card.classList.toggle('is-hidden', !visible);
        if (visible) {
          card.classList.remove('reveal-pending');
          shown += 1;
        }
      });
      empty.hidden = shown !== 0;
      if (more) more.hidden = matches <= max;
      grid.scrollLeft = 0; // mobile slider: start from the first match
      status.textContent = `${shown} layanan ditampilkan`;
    };

    const setCategory = (value) => {
      category = value;
      chips.forEach((c) => {
        const active = c.dataset.filter === value;
        c.classList.toggle('is-active', active);
        c.setAttribute('aria-pressed', String(active));
      });
      apply();
    };

    chips.forEach((chip) => chip.addEventListener('click', () => setCategory(chip.dataset.filter)));

    more?.addEventListener('click', () => { const x = grid.scrollLeft; expanded = true; apply(); grid.scrollLeft = x; });

    let timer;
    search?.addEventListener('input', () => {
      clearTimeout(timer);
      timer = setTimeout(apply, 120);
    });

    // Footer category links pre-select a filter.
    $$('[data-filter-link]').forEach((a) => a.addEventListener('click', () => setCategory(a.dataset.filterLink)));
  }

  /* ---------- Contact form: light client-side validation ---------- */
  const form = $('.contact-form');
  if (form) {
    form.addEventListener('submit', (e) => {
      const fields = $$('input[required], textarea[required], input[type="email"]', form);
      let firstInvalid = null;
      fields.forEach((f) => {
        const value = f.value.trim();
        let valid = f.required ? value !== '' : true;
        if (valid && f.type === 'email' && value) valid = /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(value);
        if (valid && f.type === 'tel') valid = /^[0-9+\-\s()]{8,20}$/.test(value);
        if (valid && f.name === 'message') valid = value.length >= 10;
        f.setAttribute('aria-invalid', String(!valid));
        if (!valid && !firstInvalid) firstInvalid = f;
      });
      if (firstInvalid) {
        e.preventDefault();
        firstInvalid.focus();
        return;
      }
      const btn = $('button[type="submit"]', form);
      btn.dataset.label = btn.lastChild.textContent;
      btn.disabled = true;
      btn.lastChild.textContent = ' Mengalihkan ke WhatsApp…';
    });
    // Re-enable the button when the visitor comes back from WhatsApp (bfcache).
    window.addEventListener('pageshow', () => {
      const btn = $('button[type="submit"]', form);
      if (btn.dataset.label) btn.lastChild.textContent = btn.dataset.label;
      btn.disabled = false;
    });
  }
})();
