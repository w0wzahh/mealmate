const navToggle = document.getElementById('navToggle');
const mainNav   = document.getElementById('mainNav');
if (navToggle && mainNav) {
  const closeNav = () => {
    mainNav.classList.remove('open');
    navToggle.setAttribute('aria-expanded', 'false');
    navToggle.setAttribute('aria-label', 'Open navigation menu');
  };
  navToggle.addEventListener('click', () => {
    const open = mainNav.classList.toggle('open');
    navToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
    navToggle.setAttribute('aria-label', open ? 'Close navigation menu' : 'Open navigation menu');
  });
  mainNav.addEventListener('click', (e) => {
    if (e.target.closest('a, .nav-btn')) closeNav();
  });
  document.addEventListener('click', (e) => {
    if (mainNav.classList.contains('open') &&
        !mainNav.contains(e.target) && !navToggle.contains(e.target)) closeNav();
  });
  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') closeNav();
  });
}

const validThemes = ['paper', 'matcha', 'ember', 'midnight'];
function applyTheme(name) {
  const legacy = { cream: 'paper', berry: 'ember' };
  if (legacy[name]) name = legacy[name];
  if (!validThemes.includes(name)) name = 'paper';
  document.documentElement.dataset.theme = name;
  try {
    localStorage.setItem('mm-theme', name);
  } catch (error) {}
  document.querySelectorAll('[data-set-theme]').forEach((b) =>
    {
      const active = b.dataset.setTheme === name;
      b.classList.toggle('active', active);
      b.setAttribute('aria-pressed', active ? 'true' : 'false');
    }
  );
}

document.querySelectorAll('[data-set-theme]').forEach((b) =>
  b.addEventListener('click', () => applyTheme(b.dataset.setTheme))
);
applyTheme(document.documentElement.dataset.theme || 'paper');

const enterRoot = document.querySelector('[data-enter]');
if (enterRoot) requestAnimationFrame(() => requestAnimationFrame(() => enterRoot.classList.add('entered')));

function bindRowDelete(container) {
  container.addEventListener('click', (e) => {
    const btn = e.target.closest('.row-del');
    if (!btn) return;
    const row = btn.closest('.ing-row, .step-row');
    if (container.children.length > 1) {
      row.remove();
      renumberSteps();
    } else {
      row.querySelectorAll('input, textarea').forEach((el) => (el.value = ''));
    }
  });
}

function renumberSteps() {
  document
    .querySelectorAll('#stepRows .step-num')
    .forEach((el, i) => (el.textContent = i + 1));
}

const ingRows = document.getElementById('ingRows');
const addIng  = document.getElementById('addIng');
if (ingRows && addIng) {
  bindRowDelete(ingRows);
  addIng.addEventListener('click', () => {
    const row = ingRows.firstElementChild.cloneNode(true);
    row.querySelectorAll('input').forEach((el) => (el.value = ''));
    ingRows.appendChild(row);
    row.querySelector('input[name="ing_name[]"]').focus();
  });
}

const stepRows = document.getElementById('stepRows');
const addStep  = document.getElementById('addStep');
if (stepRows && addStep) {
  bindRowDelete(stepRows);
  addStep.addEventListener('click', () => {
    const row = stepRows.firstElementChild.cloneNode(true);
    row.querySelectorAll('textarea').forEach((el) => (el.value = ''));
    stepRows.appendChild(row);
    renumberSteps();
    row.querySelector('textarea').focus();
  });
}

document.querySelectorAll('main > .flash').forEach((el) => {
  setTimeout(() => {
    el.style.transition = 'opacity .4s';
    el.style.opacity = '0';
    setTimeout(() => el.remove(), 400);
  }, 5000);
});

const creditsModal = document.getElementById('creditsModal');
const creditsOpen  = document.getElementById('creditsOpen');
const creditsClose = document.getElementById('creditsClose');
if (creditsModal && creditsOpen) {
  const openModal = () => {
    if (!creditsModal.open) creditsModal.showModal();
  };
  const closeModal = () => {
    if (creditsModal.open) creditsModal.close();
  };
  creditsOpen.addEventListener('click', openModal);
  document.querySelectorAll('[data-credits]').forEach((el) =>
    el.addEventListener('click', (e) => { e.preventDefault(); openModal(); }));
  creditsClose?.addEventListener('click', closeModal);
  creditsModal.addEventListener('click', (e) => {
    if (e.target === creditsModal) closeModal();
  });
}

const cookDialog = document.getElementById('cookMode');
if (cookDialog) {
  const steps = [...document.querySelectorAll('[data-cook-step]')].map((el) => el.textContent.trim());
  const openButtons = document.querySelectorAll('[data-cook-open]');
  const closeButton = cookDialog.querySelector('[data-cook-close]');
  const previousButton = document.getElementById('cookPrevious');
  const nextButton = document.getElementById('cookNext');
  const finishButton = document.getElementById('cookFinish');
  const instruction = document.getElementById('cookInstruction');
  const stepLabel = document.getElementById('cookStepLabel');
  const stepNumber = document.getElementById('cookStepNumber');
  const stepPercent = document.getElementById('cookStepPercent');
  const progress = cookDialog.querySelector('.cook-progress');
  const progressFill = document.getElementById('cookProgressFill');
  const completeForm = document.getElementById('cookCompleteForm');
  const storageKey = `mm-cook-progress:${cookDialog.dataset.recipeId}`;
  let currentStep = 0;
  try {
    currentStep = Math.max(0, Math.min(steps.length - 1, Number(localStorage.getItem(storageKey)) || 0));
  } catch (error) {}

  const renderStep = () => {
    const total = steps.length;
    const complete = currentStep === total - 1;
    const percent = Math.round(((currentStep + 1) / total) * 100);
    instruction.textContent = steps[currentStep];
    stepLabel.textContent = `Step ${currentStep + 1} of ${total}`;
    stepNumber.textContent = String(currentStep + 1).padStart(2, '0');
    stepPercent.textContent = `${percent}%`;
    progress.setAttribute('aria-valuenow', String(currentStep + 1));
    progressFill.style.width = `${percent}%`;
    previousButton.disabled = currentStep === 0;
    nextButton.hidden = complete;
    finishButton.hidden = !complete;
    try {
      localStorage.setItem(storageKey, String(currentStep));
    } catch (error) {}
  };

  const move = (delta) => {
    currentStep = Math.max(0, Math.min(steps.length - 1, currentStep + delta));
    renderStep();
  };

  openButtons.forEach((button) => button.addEventListener('click', () => {
    renderStep();
    cookDialog.showModal();
  }));
  closeButton?.addEventListener('click', () => cookDialog.close());
  previousButton?.addEventListener('click', () => move(-1));
  nextButton?.addEventListener('click', () => move(1));
  finishButton?.addEventListener('click', () => {
    if (completeForm) completeForm.requestSubmit();
    else cookDialog.close();
  });
  cookDialog.addEventListener('click', (e) => {
    if (e.target === cookDialog) cookDialog.close();
  });
  document.addEventListener('keydown', (e) => {
    if (!cookDialog.open || e.altKey || e.ctrlKey || e.metaKey) return;
    if (e.key === 'ArrowRight') {
      e.preventDefault();
      move(1);
    } else if (e.key === 'ArrowLeft') {
      e.preventDefault();
      move(-1);
    }
  });
  renderStep();
}

const noteInput = document.getElementById('recipeNote');
const noteCount = document.querySelector('[data-note-count]');
if (noteInput && noteCount) {
  noteInput.addEventListener('input', () => {
    noteCount.textContent = String(noteInput.value.length);
  });
}

const shopList = document.querySelector('.shopping-list[data-week]');
if (shopList) {
  shopList.addEventListener('change', (e) => {
    const box = e.target.closest('input[type="checkbox"][data-key]');
    if (!box) return;
    box.disabled = true;
    fetch((window.MM_BASE || '/') + 'shopping-check', {
      method: 'POST',
      headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
      body: new URLSearchParams({
        csrf: shopList.dataset.csrf,
        week: shopList.dataset.week,
        key: box.dataset.key,
        checked: box.checked ? '1' : '0'
      })
    })
      .then((r) => r.json())
      .then((d) => { if (!d.ok) box.checked = !box.checked; })
      .catch(() => { box.checked = !box.checked; })
      .finally(() => { box.disabled = false; });
  });
}

const scaler = document.querySelector('.scaler');
if (scaler) {
  scaler.addEventListener('click', (e) => {
    const btn = e.target.closest('button[data-mult]');
    if (!btn) return;
    scaler.querySelectorAll('button').forEach((b) => b.classList.remove('on'));
    btn.classList.add('on');
    const mult = parseFloat(btn.dataset.mult);
    document.querySelectorAll('.qty[data-qty]').forEach((el) => {
      const n = parseFloat(el.dataset.qty) * mult;
      const rounded = Math.round(n * 100) / 100;
      el.textContent = (Number.isInteger(rounded) ? rounded : rounded.toString())
        + (el.dataset.unit ? ' ' + el.dataset.unit : '');
    });
  });
}

const copyBtn = document.getElementById('copyList');
if (copyBtn) {
  copyBtn.addEventListener('click', async () => {
    const lines = [...document.querySelectorAll('.shopping-list .check')].map((li) =>
      '• ' + li.textContent.trim().replace(/\s+/g, ' ')
    );
    const text = 'MealMate shopping list\n' + lines.join('\n');
    try {
      await navigator.clipboard.writeText(text);
      copyBtn.classList.add('copied');
      const label = copyBtn.innerHTML;
      copyBtn.innerHTML = '✓ Copied!';
      setTimeout(() => { copyBtn.innerHTML = label; copyBtn.classList.remove('copied'); }, 1800);
    } catch (err) {}
  });
}

const plannerGrid = document.querySelector('.planner-grid');
const todayDay = plannerGrid && plannerGrid.querySelector('.day.today');
if (plannerGrid && todayDay && window.innerWidth <= 1000) {
  requestAnimationFrame(() =>
    plannerGrid.scrollTo({ left: todayDay.offsetLeft - (plannerGrid.clientWidth - todayDay.clientWidth) / 2 })
  );
}

const toTop = document.getElementById('toTop');
if (toTop) {
  window.addEventListener('scroll', () => {
    toTop.classList.toggle('show', window.scrollY > 400);
  }, { passive: true });
  toTop.addEventListener('click', () =>
    window.scrollTo({ top: 0, behavior: 'smooth' })
  );
}

document.querySelectorAll('.stat-card b[data-count]').forEach((el) => {
  const target = parseInt(el.dataset.count, 10);
  if (!target) return;
  if (window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
    el.textContent = target;
    return;
  }
  const dur = 700;
  const t0 = performance.now();
  (function tick(now) {
    const p = Math.min(1, (now - t0) / dur);
    el.textContent = Math.round(target * (1 - Math.pow(1 - p, 3)));
    if (p < 1) requestAnimationFrame(tick);
  })(t0);
});

const CHEV_SVG = '<svg class="ic chev" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="m6 9 6 6 6-6"/></svg>';
const CHECK_SVG = '<svg class="ic chk" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round"><path d="m4.5 12.5 5 5 10-11"/></svg>';
let openSelect = null;
let selectSerial = 0;

function enhanceSelect(sel) {
  if (sel.dataset.mmDone) return;
  sel.dataset.mmDone = '1';
  const wrap = document.createElement('div');
  wrap.className = 'mm-select';
  sel.classList.add('mm-native');
  sel.setAttribute('tabindex', '-1');
  sel.parentNode.insertBefore(wrap, sel);
  wrap.appendChild(sel);

  const btn = document.createElement('button');
  btn.type = 'button';
  btn.className = 'mm-select-btn';
  btn.disabled = sel.disabled;
  btn.setAttribute('aria-haspopup', 'listbox');
  btn.setAttribute('aria-expanded', 'false');
  btn.innerHTML = '<span class="mm-select-label"></span>' + CHEV_SVG;
  const menu = document.createElement('ul');
  menu.className = 'mm-menu';
  menu.id = `mm-menu-${++selectSerial}`;
  menu.setAttribute('role', 'listbox');
  btn.setAttribute('aria-controls', menu.id);
  const label = sel.labels && sel.labels[0] ? sel.labels[0].textContent.trim() : '';
  if (label) btn.setAttribute('aria-label', label);
  wrap.appendChild(btn);
  document.body.appendChild(menu);
  const labelEl = btn.querySelector('.mm-select-label');
  let hotEl = null;

  function close() {
    wrap.classList.remove('open');
    menu.classList.remove('open');
    btn.setAttribute('aria-expanded', 'false');
    btn.removeAttribute('aria-activedescendant');
    if (openSelect && openSelect.menu === menu) openSelect = null;
  }

  function hot(el) {
    menu.querySelectorAll('.hot').forEach((x) => x.classList.remove('hot'));
    hotEl = el;
    if (el) {
      el.classList.add('hot');
      btn.setAttribute('aria-activedescendant', el.id);
      el.scrollIntoView({ block: 'nearest' });
    }
  }

  function rebuild() {
    menu.innerHTML = '';
    [...sel.options].forEach((o, i) => {
      const li = document.createElement('li');
      li.className = 'mm-opt' + (o.selected ? ' sel' : '');
      li.dataset.i = i;
      li.id = `${menu.id}-option-${i}`;
      li.style.setProperty('--i', Math.min(i, 12));
      li.setAttribute('role', 'option');
      li.setAttribute('aria-selected', o.selected ? 'true' : 'false');
      const text = document.createElement('span');
      text.textContent = o.text;
      li.appendChild(text);
      if (o.selected) li.insertAdjacentHTML('beforeend', CHECK_SVG);
      menu.appendChild(li);
    });
    const cur = sel.options[sel.selectedIndex];
    labelEl.textContent = cur ? cur.text : '…';
    labelEl.classList.toggle('placeholder', !cur || cur.value === '' && sel.required);
  }
  rebuild();

  function position() {
    const r = btn.getBoundingClientRect();
    const up = innerHeight - r.bottom < 280 && r.top > innerHeight - r.bottom;
    menu.style.width = Math.max(r.width, 120) + 'px';
    menu.style.left = Math.min(Math.max(8, r.left), Math.max(8, innerWidth - menu.offsetWidth - 8)) + 'px';
    if (up) {
      menu.style.top = 'auto';
      menu.style.bottom = innerHeight - r.top + 6 + 'px';
      menu.classList.add('up');
    } else {
      menu.style.bottom = 'auto';
      menu.style.top = r.bottom + 6 + 'px';
      menu.classList.remove('up');
    }
  }

  function open() {
    if (openSelect && openSelect.menu !== menu) openSelect.close();
    openSelect = { wrap, menu, close };
    wrap.classList.add('open');
    position();
    menu.classList.add('open');
    btn.setAttribute('aria-expanded', 'true');
    hot(menu.querySelector('.sel') || menu.firstElementChild);
  }

  function pick(el) {
    if (!el) return;
    sel.selectedIndex = parseInt(el.dataset.i, 10);
    sel.dispatchEvent(new Event('change', { bubbles: true }));
    rebuild();
    close();
    btn.focus();
  }

  wrap.mmOpen = open;
  btn.addEventListener('click', () =>
    wrap.classList.contains('open') ? close() : open()
  );
  menu.addEventListener('click', (e) => {
    const li = e.target.closest('.mm-opt');
    if (li) pick(li);
  });
  menu.addEventListener('mousemove', (e) => {
    const li = e.target.closest('.mm-opt');
    if (li && li !== hotEl) hot(li);
  });
  wrap.addEventListener('keydown', (e) => {
    const open = wrap.classList.contains('open');
    if (e.key === 'Escape' && open) {
      close();
      btn.focus();
    } else if ((e.key === 'ArrowDown' || e.key === 'Enter' || e.key === ' ') && !open) {
      e.preventDefault();
      open();
    } else if (e.key === 'ArrowDown' && open) {
      e.preventDefault();
      hot(hotEl && hotEl.nextElementSibling ? hotEl.nextElementSibling : menu.firstElementChild);
    } else if (e.key === 'ArrowUp' && open) {
      e.preventDefault();
      hot(hotEl && hotEl.previousElementSibling ? hotEl.previousElementSibling : menu.lastElementChild);
    } else if (e.key === 'Enter' && open) {
      e.preventDefault();
      pick(hotEl);
    } else if (e.key.length === 1 && /\S/.test(e.key)) {
      const items = [...menu.children];
      const start = items.indexOf(hotEl) + 1;
      const found = items.slice(start).concat(items.slice(0, start))
        .find((li) => li.textContent.trim().toLowerCase().startsWith(e.key.toLowerCase()));
      if (found) {
        if (!open) open();
        hot(found);
      }
    }
  });
  sel.addEventListener('change', rebuild);
}

document.querySelectorAll('select').forEach(enhanceSelect);

document.addEventListener('click', (e) => {
  if (openSelect && !openSelect.wrap.contains(e.target) && !openSelect.menu.contains(e.target)) {
    openSelect.close();
  }
});
document.addEventListener('click', (e) => {
  const submitter = e.target.closest('button[type="submit"], input[type="submit"]');
  if (!submitter || !submitter.form) return;
  const bad = [...submitter.form.querySelectorAll('select.mm-native[required]')]
    .find((s) => !s.value);
  if (!bad) return;
  e.preventDefault();
  e.stopImmediatePropagation();
  const wrap = bad.closest('.mm-select');
  wrap.classList.remove('mm-err');
  void wrap.offsetWidth;
  wrap.classList.add('mm-err');
  setTimeout(() => wrap.classList.remove('mm-err'), 800);
  if (wrap.mmOpen) wrap.mmOpen();
}, true);
document.addEventListener('invalid', (e) => {
  const wrap = e.target instanceof Element ? e.target.closest('.mm-select') : null;
  if (!wrap) return;
  wrap.classList.add('mm-err');
  setTimeout(() => wrap.classList.remove('mm-err'), 800);
}, true);
window.addEventListener('scroll', (e) => {
  if (openSelect && !(e.target instanceof Element && e.target.closest('.mm-menu'))) {
    openSelect.close();
  }
}, { passive: true, capture: true });
window.addEventListener('resize', () => {
  if (openSelect) openSelect.close();
});

if (document.body.dataset.party === '1' &&
    !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const colors = ['#e4572e', '#f5a623', '#4e8d3a', '#8e44ad', '#17a2b8', '#f2934c'];
  for (let i = 0; i < 60; i++) {
    const p = document.createElement('span');
    p.className = 'confetti-piece';
    p.style.setProperty('--x', Math.random() * 100 + 'vw');
    p.style.setProperty('--s', 6 + Math.random() * 7 + 'px');
    p.style.setProperty('--c', colors[i % colors.length]);
    p.style.setProperty('--r', (Math.random() * 720 - 360) + 'deg');
    p.style.setProperty('--t', 1.6 + Math.random() * 1.6 + 's');
    p.style.setProperty('--dl', Math.random() * 0.5 + 's');
    document.body.appendChild(p);
    setTimeout(() => p.remove(), 4200);
  }
}

const revealTargets = document.querySelectorAll(
  '.feature-card, .stat-card, .day, .check, .comment, .empty, .credits-link'
);
if (revealTargets.length && 'IntersectionObserver' in window &&
    !window.matchMedia('(prefers-reduced-motion: reduce)').matches) {
  const revealObserver = new IntersectionObserver((entries) => {
    entries.forEach((entry) => {
      if (!entry.isIntersecting) return;
      const el = entry.target;
      const idx = Array.prototype.indexOf.call(el.parentElement.children, el);
      el.style.setProperty('--d', Math.min(Math.max(idx, 0) * 55, 330) + 'ms');
      el.classList.add('in');
      el.addEventListener('transitionend', () => el.classList.remove('rv'), { once: true });
      revealObserver.unobserve(el);
    });
  }, { threshold: .12, rootMargin: '0px 0px -6% 0px' });
  revealTargets.forEach((el) => {
    el.classList.add('rv');
    revealObserver.observe(el);
  });
}
