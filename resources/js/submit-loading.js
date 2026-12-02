const loadingStates = new WeakMap();
const loadingElements = new Set();

function getLoadingLabel(button) {
  if (button.dataset.loadingText) {
    return button.dataset.loadingText;
  }

  const label = button.textContent.toLocaleLowerCase();

  if (/\b(tambah|add|create|buat)\b/.test(label)) {
    return 'Menambahkan...';
  }

  if (/\b(simpan|save|update|perbarui)\b/.test(label)) {
    return 'Menyimpan...';
  }

  if (/\b(daftar|register)\b/.test(label)) {
    return 'Mendaftarkan...';
  }

  return 'Memproses...';
}

function setLoadingState(element, label) {
  if (loadingStates.has(element)) {
    return;
  }

  // Simpan tampilan dan atribut awal agar state bisa dipulihkan saat halaman dari cache dipulihkan.
  loadingStates.set(element, {
    children: Array.from(element.childNodes, (node) => node.cloneNode(true)),
    className: element.getAttribute('class'),
    ariaBusy: element.getAttribute('aria-busy'),
    ariaDisabled: element.getAttribute('aria-disabled'),
    disabled: element instanceof HTMLButtonElement ? element.disabled : null,
  });
  loadingElements.add(element);
  element.classList.add('d-inline-flex', 'align-items-center', 'justify-content-center', 'gap-2');

  const spinner = document.createElement('span');
  spinner.className = 'spinner-border spinner-border-sm';
  spinner.setAttribute('aria-hidden', 'true');

  const status = document.createElement('span');
  status.textContent = label;

  if (element instanceof HTMLButtonElement && !element.textContent.trim()) {
    status.className = 'visually-hidden';
  }

  element.replaceChildren(spinner, status);
  element.setAttribute('aria-busy', 'true');

  if (element instanceof HTMLAnchorElement) {
    element.setAttribute('aria-disabled', 'true');
  } else {
    // Tunda disable agar browser tetap mengirim submitter dalam request form.
    requestAnimationFrame(() => {
      if (loadingStates.has(element)) {
        element.disabled = true;
      }
    });
  }
}

function resetLoadingState(element) {
  const state = loadingStates.get(element);

  if (!state) {
    return;
  }

  element.replaceChildren(...state.children);
  if (state.className === null) {
    element.removeAttribute('class');
  } else {
    element.setAttribute('class', state.className);
  }

  if (state.disabled !== null) {
    element.disabled = state.disabled;
  }

  if (state.ariaBusy === null) {
    element.removeAttribute('aria-busy');
  } else {
    element.setAttribute('aria-busy', state.ariaBusy);
  }

  if (state.ariaDisabled === null) {
    element.removeAttribute('aria-disabled');
  } else {
    element.setAttribute('aria-disabled', state.ariaDisabled);
  }

  loadingStates.delete(element);
  loadingElements.delete(element);
}

document.addEventListener('submit', (event) => {
  const form = event.target;
  const button = event.submitter;

  if (button instanceof HTMLButtonElement && loadingStates.has(button)) {
    event.preventDefault();
    return;
  }

  if (
    event.defaultPrevented
    || !(form instanceof HTMLFormElement)
    || !(button instanceof HTMLButtonElement)
    || button.type !== 'submit'
    || button.disabled
    || (!form.noValidate && !form.checkValidity())
  ) {
    return;
  }

  setLoadingState(button, getLoadingLabel(button));
});

document.addEventListener('click', (event) => {
  if (!(event.target instanceof Element)) {
    return;
  }

  const link = event.target.closest('a.admin-create-btn');

  if (
    !(link instanceof HTMLAnchorElement)
    || event.defaultPrevented
    || event.button !== 0
    || event.metaKey
    || event.ctrlKey
    || event.shiftKey
    || event.altKey
    || (link.target && link.target !== '_self')
  ) {
    return;
  }

  setLoadingState(link, 'Membuka...');
});

window.addEventListener('pageshow', () => {
  loadingElements.forEach(resetLoadingState);
});
