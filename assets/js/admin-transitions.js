/* Benda admin – page-change direction for cross-page View Transitions.
   Loaded (blocking, tiny) in <head> so the listeners exist before the new page is first shown. */
(() => {
  'use strict';
  const root = document.documentElement;
  const supported = 'onpagereveal' in window;
  if (supported) root.classList.add('has-vt');

  const KEY = 'benda-admin-nav';
  const here = () => parseInt(root.dataset.navIndex || '0', 10);
  // An interrupted transition (very fast clicks) rejects its promises; that is harmless.
  const quiet = (vt) => [vt.ready, vt.finished, vt.updateCallbackDone].forEach((p) => p && p.catch(() => {}));

  window.addEventListener('pageswap', (e) => {
    try { sessionStorage.setItem(KEY, String(here())); } catch (_) { /* storage off */ }
    try { sessionStorage.setItem(KEY + '-scroll', String(document.querySelector('.admin-sidebar')?.scrollTop || 0)); } catch (_) { /* storage off */ }
    if (e.viewTransition) quiet(e.viewTransition);
  });

  window.addEventListener('pagereveal', (e) => {
    // The menu is long: keep its scroll position, and make sure the active item is visible.
    const side = document.querySelector('.admin-sidebar');
    const active = side?.querySelector('.admin-nav .is-active');
    if (side && active) {
      try { side.scrollTop = parseInt(sessionStorage.getItem(KEY + '-scroll') || '0', 10); } catch (_) { /* storage off */ }
      const a = active.getBoundingClientRect();
      if (a.bottom > window.innerHeight || a.top < 0) side.scrollTop += a.top - window.innerHeight / 2;
    }
    const list = document.querySelector('.settings-side');
    const open = list?.querySelector('.is-active');
    if (open && open.offsetTop + open.offsetHeight > list.clientHeight) list.scrollTop = open.offsetTop - list.clientHeight / 2;
    const vt = e.viewTransition;
    let from = NaN;
    try { from = parseInt(sessionStorage.getItem(KEY) || '', 10); } catch (_) { /* storage off */ }
    try { sessionStorage.setItem(KEY, String(here())); } catch (_) { /* storage off */ }
    if (!vt) return;
    quiet(vt);
    // Going up the menu plays the animation the other way round.
    vt.types.add(!Number.isNaN(from) && here() < from ? 'backward' : 'forward');
  });
})();
