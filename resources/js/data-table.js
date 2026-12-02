const columnVisibilityOverridesByTable = new Map();
const mobileViewport = window.matchMedia('(max-width: 576px)');

function setColumnVisibility(tableRoot, columnKey, isVisible) {
  tableRoot.querySelectorAll('[data-column-key]').forEach((cell) => {
    if (cell.dataset.columnKey === columnKey) {
      cell.hidden = !isVisible;
      cell.classList.toggle(
        'is-responsive-visible',
        isVisible && mobileViewport.matches && cell.hasAttribute('data-mobile-hidden'),
      );
    }
  });
}

function updateEmptyStateColspan(tableRoot) {
  // Baris kosong harus mengikuti jumlah kolom yang masih terlihat.
  const visibleColumns = Array.from(tableRoot.querySelectorAll('thead th'))
    .filter((header) => !header.hidden && getComputedStyle(header).display !== 'none')
    .length;

  tableRoot.querySelectorAll('tbody td[colspan]').forEach((cell) => {
    cell.colSpan = visibleColumns;
  });
}

function initializeTable(tableRoot) {
  // Preferensi pengguna berlaku selama halaman aktif, termasuk setelah hasil live search diganti.
  const visibilityOverrides = columnVisibilityOverridesByTable.get(tableRoot.dataset.adminDataTable);

  tableRoot.querySelectorAll('[data-table-column-toggle]').forEach((toggle) => {
    const columnKey = toggle.dataset.tableColumnToggle;
    const mobileDefaultHidden = mobileViewport.matches && toggle.dataset.mobileHidden === 'true';
    const isVisible = visibilityOverrides?.has(columnKey)
      ? visibilityOverrides.get(columnKey)
      : !mobileDefaultHidden;

    toggle.checked = isVisible;
    setColumnVisibility(tableRoot, columnKey, isVisible);
  });

  updateEmptyStateColspan(tableRoot);
}

function initializeAddedTables(node) {
  if (!(node instanceof Element)) return;

  if (node.matches('[data-admin-data-table]')) {
    initializeTable(node);
  }

  node.querySelectorAll('[data-admin-data-table]').forEach(initializeTable);
}

document.querySelectorAll('[data-admin-data-table]').forEach(initializeTable);

document.addEventListener('change', (event) => {
  if (!(event.target instanceof Element)) return;

  const toggle = event.target.closest('[data-table-column-toggle]');

  if (toggle) {
    const tableRoot = toggle.closest('[data-admin-data-table]');
    if (!tableRoot) return;

    const tableKey = tableRoot.dataset.adminDataTable;
    const columnKey = toggle.dataset.tableColumnToggle;
    const visibilityOverrides = columnVisibilityOverridesByTable.get(tableKey) ?? new Map();
    visibilityOverrides.set(columnKey, toggle.checked);
    columnVisibilityOverridesByTable.set(tableKey, visibilityOverrides);
    setColumnVisibility(tableRoot, columnKey, toggle.checked);
    updateEmptyStateColspan(tableRoot);
    return;
  }

  const pageSize = event.target.closest('[data-table-page-size]');
  if (pageSize?.form) {
    pageSize.form.requestSubmit();
  }
});

document.addEventListener('toggle', (event) => {
  const menu = event.target;
  if (
    !(menu instanceof HTMLDetailsElement)
    || !menu.matches('.admin-table-view-options, .admin-row-actions')
  ) {
    return;
  }

  const tableCard = menu.closest('.admin-table-card');
  if (!tableCard) return;

  if (menu.matches('.admin-row-actions') && menu.open) {
    document.querySelectorAll('.admin-row-actions[open]').forEach((otherMenu) => {
      if (otherMenu !== menu) {
        otherMenu.open = false;
      }
    });
  }

  tableCard.classList.toggle(
    'is-column-menu-open',
    Boolean(tableCard.querySelector('.admin-table-view-options[open]')),
  );
  tableCard.classList.toggle(
    'is-row-action-menu-open',
    Boolean(tableCard.querySelector('.admin-row-actions[open]')),
  );
}, true);

mobileViewport.addEventListener('change', () => {
  document.querySelectorAll('[data-admin-data-table]').forEach(initializeTable);
});

document.addEventListener('click', (event) => {
  if (!(event.target instanceof Element) || document.querySelector('dialog[open]')) return;

  document.querySelectorAll(
    '.admin-table-view-options[open], .admin-row-actions[open]',
  ).forEach((menu) => {
    if (!menu.contains(event.target)) {
      menu.open = false;
    }
  });
});

document.addEventListener('keydown', (event) => {
  if (event.key !== 'Escape') return;

  const openMenu = Array.from(document.querySelectorAll(
    '.admin-table-view-options[open], .admin-row-actions[open]',
  )).find((menu) => menu.contains(document.activeElement));

  if (!openMenu) return;

  event.preventDefault();
  event.stopPropagation();
  openMenu.open = false;
  openMenu.querySelector('summary')?.focus();
});

new MutationObserver((records) => {
  // Live search mengganti DOM tabel; inisialisasi kembali kontrol pada tabel yang baru.
  records.forEach((record) => {
    record.addedNodes.forEach(initializeAddedTables);
  });
}).observe(document.body, {
  childList: true,
  subtree: true,
});
