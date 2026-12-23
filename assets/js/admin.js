/* Benda admin panel – vanilla JS (CSP-safe: no inline handlers) */
(() => {
  'use strict';
  const $ = (s, c = document) => c.querySelector(s);
  const $$ = (s, c = document) => Array.from(c.querySelectorAll(s));

  // Mobile sidebar menu
  const toggle = $('[data-admin-toggle]');
  const menu = $('#admin-menu');
  toggle?.addEventListener('click', () => {
    const open = menu.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(open));
    toggle.setAttribute('aria-label', open ? 'Tutup menu' : 'Buka menu');
  });

  // Confirm before destructive actions
  $$('form[data-confirm]').forEach((f) => f.addEventListener('submit', (e) => {
    if (!window.confirm(f.dataset.confirm)) e.preventDefault();
  }));

  // Auto-submit filter selects
  $$('form[data-autosubmit] select').forEach((s) => s.addEventListener('change', () => s.form.submit()));

  // Category code generated from name (until the user edits it)
  const src = $('[data-slug-source]');
  const target = $('[data-slug-target]');
  if (src && target) {
    let touched = target.value !== '';
    target.addEventListener('input', () => { touched = true; });
    src.addEventListener('input', () => {
      if (!touched) target.value = src.value.toLowerCase().normalize('NFD').replace(/[̀-ͯ]/g, '').replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
    });
  }

  // Character counters
  $$('[data-counter]').forEach((el) => {
    const out = document.createElement('span');
    out.className = 'counter';
    el.insertAdjacentElement('afterend', out);
    const max = el.getAttribute('maxlength');
    const update = () => { out.textContent = `${el.value.length}${max ? ' / ' + max : ''} karakter`; };
    el.addEventListener('input', update);
    update();
  });

  // Repeatable rows
  $$('[data-repeat]').forEach((box) => {
    const rows = $('[data-repeat-rows]', box);
    const tpl = $('[data-repeat-template]', box);
    $('[data-repeat-add]', box).addEventListener('click', () => {
      rows.appendChild(tpl.content.cloneNode(true));
      const last = rows.lastElementChild;
      $('input, textarea', last)?.focus();
      markDirty();
    });
    rows.addEventListener('click', (e) => {
      const btn = e.target.closest('[data-repeat-remove]');
      if (!btn) return;
      btn.closest('[data-repeat-row]').remove();
      markDirty();
    });
  });

  // Image preview before upload
  $$('[data-image-input]').forEach((input) => input.addEventListener('change', () => {
    const file = input.files?.[0];
    const box = input.closest('.image-field')?.querySelector('[data-image-preview]');
    if (!file || !box || !file.type.startsWith('image/')) return;
    const img = document.createElement('img');
    img.alt = 'Pratinjau';
    const reader = new FileReader(); // a data: URL, because the CSP does not allow blob: images
    reader.onload = () => { img.src = reader.result; box.replaceChildren(img); };
    reader.readAsDataURL(file);
  }));

  // Warn when leaving a settings form with unsaved changes
  let dirty = false;
  function markDirty() { dirty = true; }
  const dirtyForm = $('form[data-dirty-check]');
  if (dirtyForm) {
    dirtyForm.addEventListener('input', markDirty);
    dirtyForm.addEventListener('change', markDirty);
    dirtyForm.addEventListener('submit', () => { dirty = false; });
    window.addEventListener('beforeunload', (e) => { if (dirty) { e.preventDefault(); e.returnValue = ''; } });
  }

  // Enter in a one-line field must not publish the article by accident
  $('form[data-no-enter]')?.addEventListener('keydown', (e) => {
    if (e.key === 'Enter' && e.target.matches('input')) e.preventDefault();
  });

  // "12/200" counter in the label
  $$('[data-count-for]').forEach((out) => {
    const el = document.getElementById(out.dataset.countFor);
    const update = () => { out.textContent = `${el.value.length}/${out.dataset.max}`; };
    el.addEventListener('input', update);
    update();
  });

  // Google result preview
  const serp = $('[data-serp]');
  if (serp) {
    const read = (...ids) => ids.map((id) => document.getElementById(id).value.trim()).find(Boolean);
    const cut = (s, n) => (s.length > n ? s.slice(0, n - 1) + '…' : s);
    const update = () => {
      $('[data-serp-title]', serp).textContent = cut(`${read('meta_title', 'judul') || 'Judul artikel'} | ${serp.dataset.site}`, 70);
      $('[data-serp-desc]', serp).textContent = cut(read('meta_description', 'ringkasan') || 'Ringkasan artikel tampil di sini.', 160);
      $('[data-serp-slug]', serp).textContent = read('slug') || '';
    };
    serp.closest('form').addEventListener('input', update);
    update();
  }

  // Article editor (same tools as the PompaBW admin). The textarea holds the HTML that is saved;
  // the server cleans it again with HtmlSanitizer.
  $$('[data-editor]').forEach((box) => {
    const field = $('textarea', box);
    const bar = $('.editor__bar', box);
    const file = $('[data-editor-file]', box);
    const status = $('[data-editor-status]');
    const alignButtons = $$('[data-align]', bar);
    const BLOCKS = 'p,h2,h3,h4,li,blockquote,figure,figcaption,th,td';
    const ALIGNS = ['center', 'right', 'justify'];
    const esc = (s) => s.replace(/[&<>"]/g, (c) => `&#${c.charCodeAt(0)};`);
    let htmlMode = false;
    let range = null;

    const area = document.createElement('div');
    area.className = 'editor__area article-body';
    area.contentEditable = 'true';
    area.setAttribute('role', 'textbox');
    area.setAttribute('aria-multiline', 'true');
    area.setAttribute('aria-labelledby', 'isi-label');
    area.dataset.placeholder = 'Mulai menulis di sini…';
    box.append(area);
    bar.hidden = false;
    box.classList.add('is-ready');
    $('#isi-label')?.addEventListener('click', () => area.focus());
    document.execCommand('defaultParagraphSeparator', false, 'p');

    const isEmpty = () => !area.textContent.trim() && !$('img, table, iframe, hr', area);
    const toArea = () => {
      const doc = new DOMParser().parseFromString(field.value, 'text/html');
      $$('script, style', doc).forEach((el) => el.remove());
      area.replaceChildren(...doc.body.childNodes);
      if (!area.childNodes.length) area.innerHTML = '<p><br></p>';
    };
    const sync = () => {
      area.classList.toggle('is-empty', isEmpty() && !$('li, h2, h3, blockquote', area));
      if (!htmlMode) field.value = isEmpty() ? '' : area.innerHTML;
    };
    const say = (text, isError = false) => { status.textContent = text; status.classList.toggle('is-error', isError); };

    const remember = () => {
      const sel = window.getSelection();
      if (sel.rangeCount && area.contains(sel.anchorNode)) range = sel.getRangeAt(0).cloneRange();
    };
    const restore = () => {
      area.focus();
      if (!range) return;
      const sel = window.getSelection();
      sel.removeAllRanges();
      sel.addRange(range);
    };
    const exec = (cmd, value) => { document.execCommand(cmd, false, value); };

    // Alignment is stored as a class on each selected block (innermost one, e.g. <li>, not <ul>)
    const selectedBlocks = () => {
      const sel = window.getSelection();
      if (!sel.rangeCount || !area.contains(sel.anchorNode)) return [];
      const r = sel.getRangeAt(0);
      const hit = $$(BLOCKS, area).filter((el) => r.intersectsNode(el));
      const inner = hit.filter((el) => !hit.some((o) => o !== el && el.contains(o)));
      if (!r.collapsed) return inner;
      const own = (r.startContainer.nodeType === 1 ? r.startContainer : r.startContainer.parentNode).closest(BLOCKS);
      return own && area.contains(own) ? [own] : [];
    };
    const showAlign = () => {
      const first = selectedBlocks()[0];
      const now = first && (ALIGNS.find((a) => first.classList.contains('ta-' + a)) || 'left');
      alignButtons.forEach((b) => b.setAttribute('aria-pressed', String(b.dataset.align === now)));
    };
    const align = (value) => {
      if (!selectedBlocks().length) exec('formatBlock', 'p'); // loose text: give it a paragraph first
      selectedBlocks().forEach((el) => {
        el.classList.remove(...ALIGNS.map((a) => 'ta-' + a));
        if (value !== 'left') el.classList.add('ta-' + value);
        if (!el.className) el.removeAttribute('class');
      });
      showAlign();
    };

    const addLink = () => {
      let url = window.prompt('Alamat link:', 'https://')?.trim();
      if (!url || url === 'https://') return;
      if (!/^(https?:\/\/|mailto:|tel:|\/|#)/i.test(url)) url = 'https://' + url;
      restore();
      if (!window.getSelection().isCollapsed) { exec('createLink', url); return; }
      const text = window.prompt('Teks link:', url);
      if (!text) return;
      restore();
      exec('insertHTML', `<a href="${esc(url)}">${esc(text)}</a>`);
    };
    const addTable = () => {
      const ask = (label, max) => {
        const v = window.prompt(`${label} (1–${max}):`, '3');
        return v === null ? 0 : Math.min(max, Math.max(1, parseInt(v, 10) || 3));
      };
      const cols = ask('Jumlah kolom', 6);
      const rows = cols && ask('Jumlah baris isi', 20);
      if (!rows) return;
      const cells = (tag, text) => Array.from({ length: cols }, (_, i) => `<${tag}>${text(i)}</${tag}>`).join('');
      restore();
      exec('insertHTML', `<table><thead><tr>${cells('th', (i) => 'Judul ' + (i + 1))}</tr></thead><tbody>${`<tr>${cells('td', () => '-')}</tr>`.repeat(rows)}</tbody></table><p><br></p>`);
    };
    const toggleHtml = (btn) => {
      if (htmlMode) { htmlMode = false; toArea(); } else { sync(); htmlMode = true; range = null; }
      box.classList.toggle('is-html', htmlMode);
      btn.setAttribute('aria-pressed', String(htmlMode));
      $$('button', bar).forEach((b) => { if (b !== btn) b.disabled = htmlMode; });
      (htmlMode ? field : area).focus();
    };

    bar.addEventListener('mousedown', (e) => e.preventDefault()); // keep the text selection
    bar.addEventListener('click', (e) => {
      const btn = e.target.closest('button');
      if (!btn) return;
      const { cmd, block, action } = btn.dataset;
      if (action === 'html') { toggleHtml(btn); return; }
      remember();
      if (action === 'image') { file.click(); return; }
      restore();
      if (cmd) exec(cmd);
      if (block) exec('formatBlock', block);
      if (btn.dataset.align) align(btn.dataset.align);
      if (action === 'link') addLink();
      if (action === 'table') addTable();
      remember();
      sync();
      markDirty();
    });

    file.addEventListener('change', async () => {
      const img = file.files[0];
      file.value = '';
      if (!img) return;
      if (img.size > 2 * 1024 * 1024) { say('Ukuran gambar maksimal 2 MB.', true); return; }
      const data = new FormData();
      data.append('gambar', img);
      data.append('csrf_token', $('[name="csrf_token"]', field.form).value);
      say('Mengunggah gambar…');
      try {
        const res = await fetch(box.dataset.uploadUrl, { method: 'POST', body: data });
        const json = await res.json().catch(() => ({}));
        if (!json.url) throw new Error(json.error || 'Gambar gagal diunggah. Simpan draft, muat ulang halaman, lalu coba lagi.');
        const alt = window.prompt('Deskripsi gambar:', img.name.replace(/\.[^.]+$/, '').replace(/[-_]+/g, ' ')) || '';
        restore();
        exec('insertHTML', `<figure><img src="${esc(json.url)}" alt="${esc(alt)}">${alt ? `<figcaption>${esc(alt)}</figcaption>` : ''}</figure><p><br></p>`);
        remember();
        sync();
        markDirty();
        say('Gambar ditambahkan.');
      } catch (err) {
        say(err instanceof TypeError ? 'Koneksi terputus. Coba lagi.' : err.message, true);
      }
    });

    area.addEventListener('paste', (e) => {
      const html = e.clipboardData.getData('text/html');
      e.preventDefault();
      if (html) {
        const tmp = document.createElement('div');
        tmp.append(clean(html, box.dataset.mediaBase));
        exec('insertHTML', tmp.innerHTML);
      } else {
        exec('insertText', e.clipboardData.getData('text/plain'));
      }
    });
    area.addEventListener('input', sync);
    area.addEventListener('blur', remember);
    document.addEventListener('selectionchange', () => { if (!htmlMode && document.activeElement === area) showAlign(); });
    field.form.addEventListener('submit', sync);
    toArea();
    sync();
  });

  // Pasted text: keep simple formatting, tables, and images that are already on this site
  function clean(html, mediaBase) {
    const keep = { P: 'p', DIV: 'p', H1: 'h2', H2: 'h2', H3: 'h3', H4: 'h3', STRONG: 'strong', B: 'strong', EM: 'em', I: 'em', U: 'u', UL: 'ul', OL: 'ol', LI: 'li', BLOCKQUOTE: 'blockquote', A: 'a', BR: 'br', TABLE: 'table', THEAD: 'thead', TBODY: 'tbody', TR: 'tr', TH: 'th', TD: 'td', FIGURE: 'figure', FIGCAPTION: 'figcaption', IMG: 'img' };
    const copy = (from, to) => from.childNodes.forEach((n) => {
      if (n.nodeType === 3) { to.append(n.data); return; }
      if (n.nodeType !== 1 || /^(SCRIPT|STYLE|META|TITLE|IFRAME|SVG|TEMPLATE)$/i.test(n.tagName)) return;
      let tag = keep[n.tagName];
      const attrs = {};
      if (tag === 'strong' && n.style.fontWeight === 'normal') tag = null; // Google Docs wraps everything in <b>
      if (!tag && n.tagName === 'SPAN') tag = parseInt(n.style.fontWeight, 10) >= 600 ? 'strong' : n.style.fontStyle === 'italic' ? 'em' : null;
      if (tag === 'a') {
        attrs.href = n.getAttribute('href') || '';
        if (!/^(https?:|mailto:|tel:)/i.test(attrs.href)) tag = null;
      }
      if (tag === 'img') {
        const url = new URL(n.getAttribute('src') || '', location.href);
        if (url.origin !== location.origin || !url.pathname.startsWith(new URL(mediaBase, location.href).pathname)) return;
        attrs.src = url.pathname;
        attrs.alt = n.getAttribute('alt') || '';
      }
      if (/^(p|h2|h3|li|blockquote|figure|th|td)$/.test(tag || '')) {
        const value = n.style.textAlign || (n.className.match(/(?:^|\s)ta-(\w+)/) || [])[1];
        if (/^(center|right|justify)$/.test(value)) attrs.class = 'ta-' + value;
      }
      let dest = to;
      if (tag) {
        dest = document.createElement(tag);
        Object.entries(attrs).forEach(([k, v]) => dest.setAttribute(k, v));
        to.append(dest);
      }
      copy(n, dest);
    });
    const out = document.createDocumentFragment();
    copy(new DOMParser().parseFromString(html, 'text/html').body, out);
    return out;
  }

  const reduceMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

  // Live clock in the top bar
  const clock = $('[data-clock]');
  if (clock) {
    const fmt = new Intl.DateTimeFormat('id-ID', { weekday: 'long', day: 'numeric', month: 'short', year: 'numeric', hour: '2-digit', minute: '2-digit', timeZone: 'Asia/Jakarta' });
    const tick = () => { clock.textContent = fmt.format(new Date()).replace(' pukul ', ' · '); };
    tick();
    setInterval(tick, 15000);
  }

  // Dashboard numbers count up
  if (!reduceMotion) {
    $$('.stat-card__value').forEach((el, i) => {
      const raw = el.textContent.trim();
      if (!/^\d{1,5}$/.test(raw)) return; // only plain numbers, e.g. not "18/18"
      const end = parseInt(raw, 10);
      if (!end) return;
      const start = performance.now() + 150 + i * 70;
      const dur = 900;
      el.textContent = '0';
      const step = (now) => {
        const t = Math.min(Math.max((now - start) / dur, 0), 1);
        el.textContent = String(Math.round(end * (1 - Math.pow(1 - t, 3))));
        if (t < 1) requestAnimationFrame(step);
      };
      requestAnimationFrame(step);
    });
  }

  // Leaving for another admin page: the clicked menu item reacts, a progress bar runs at the top,
  // and browsers without cross-page View Transitions also play the exit animation here.
  if (document.body.classList.contains('admin')) {
    const hasVT = document.documentElement.classList.contains('has-vt');
    const navLinks = $$('.admin-nav a[href]').filter((a) => a.target !== '_blank');
    const trim = (p) => p.replace(/\/$/, '');
    const indexOf = (url) => {
      const u = trim(url.pathname);
      let best = -1; let len = -1;
      navLinks.forEach((a, i) => {
        const p = trim(a.pathname);
        if ((u === p || u.startsWith(p + '/')) && p.length > len) { best = i; len = p.length; }
      });
      return best;
    };
    const here = parseInt(document.documentElement.dataset.navIndex || '0', 10);

    document.addEventListener('click', (e) => {
      const a = e.target.closest('a[href]');
      if (!a || e.defaultPrevented || e.button !== 0 || e.metaKey || e.ctrlKey || e.shiftKey || e.altKey) return;
      if (a.target === '_blank' || a.hasAttribute('download') || a.origin !== location.origin) return;
      if (!a.pathname.includes('/admin') || a.pathname.includes('/export')) return;
      if (a.pathname === location.pathname && a.search === location.search) return;

      if (a.closest('.admin-nav')) a.classList.add('is-pressed');
      document.body.classList.add('is-navigating');
      if (hasVT || reduceMotion) return; // the browser animates the change itself

      e.preventDefault();
      const target = indexOf(new URL(a.href));
      document.body.style.setProperty('--leave-dir', target >= 0 && target * 100 < here ? '-1' : '1');
      document.body.classList.add('is-leaving');
      setTimeout(() => { location.href = a.href; }, 220);
    });

    // Coming back with the Back button restores the page from cache: reset its state.
    window.addEventListener('pageshow', () => {
      document.body.classList.remove('is-leaving', 'is-navigating');
      $$('.is-pressed').forEach((el) => el.classList.remove('is-pressed'));
    });
  }
})();