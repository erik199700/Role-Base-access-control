document.querySelectorAll('form[data-live-search]').forEach((form) => {
  const input = form.querySelector('input[name="search"]');
  const status = form.querySelector('[data-live-search-status]');
  const clearLink = form.querySelector('[data-live-search-clear]');

  if (!input || !status || !clearLink) return;

  let debounceTimer;
  let activeRequest;
  let requestId = 0;

  const setStatus = (message, isError = false) => {
    status.textContent = message;
    status.hidden = message === '';
    status.classList.toggle('is-error', isError);
  };

  const search = async () => {
    const currentRequestId = ++requestId;
    const query = input.value.trim();
    const url = new URL(form.action, window.location.href);
    const currentUrl = new URL(window.location.href);

    // Pertahankan filter lain, tetapi pencarian baru selalu dimulai dari halaman pertama.
    currentUrl.searchParams.forEach((value, key) => {
      if (key !== input.name && key !== 'page') {
        url.searchParams.append(key, value);
      }
    });

    if (query) {
      url.searchParams.set(input.name, query);
    } else {
      url.searchParams.delete(input.name);
    }

    url.searchParams.delete('page');
    clearLink.hidden = query === '';
    // Batalkan permintaan sebelumnya agar hasil lama tidak menimpa pencarian terbaru.
    activeRequest?.abort();
    activeRequest = new AbortController();
    form.setAttribute('aria-busy', 'true');
    document.querySelector('[data-live-search-results]')?.setAttribute('aria-busy', 'true');
    setStatus('Mencari...');

    try {
      const response = await fetch(url, {
        credentials: 'same-origin',
        headers: {
          Accept: 'text/html',
          'X-Requested-With': 'XMLHttpRequest',
        },
        signal: activeRequest.signal,
      });

      if (!response.ok) {
        throw new Error(`Pencarian gagal dengan status ${response.status}.`);
      }

      const html = await response.text();
      const documentFromResponse = new DOMParser().parseFromString(html, 'text/html');
      const nextResults = documentFromResponse.querySelector('[data-live-search-results]');
      const currentResults = document.querySelector('[data-live-search-results]');

      if (!nextResults || !currentResults) {
        throw new Error('Respons pencarian tidak berisi daftar data.');
      }

      currentResults.replaceWith(nextResults);
      window.history.replaceState(window.history.state, '', url);
      const resultCount = nextResults.querySelector('[data-live-search-count]')?.textContent.trim();
      setStatus(resultCount ? `Ditemukan ${resultCount.toLowerCase()}.` : 'Pencarian selesai.');
    } catch (error) {
      if (error.name === 'AbortError') return;

      setStatus('Pencarian gagal. Silakan coba kembali.', true);
    } finally {
      // Hanya permintaan terakhir yang boleh menghapus indikator loading.
      if (currentRequestId === requestId) {
        form.removeAttribute('aria-busy');
        document.querySelector('[data-live-search-results]')?.removeAttribute('aria-busy');
        activeRequest = null;
      }
    }
  };

  input.addEventListener('input', () => {
    window.clearTimeout(debounceTimer);
    requestId++;
    activeRequest?.abort();
    form.removeAttribute('aria-busy');
    document.querySelector('[data-live-search-results]')?.removeAttribute('aria-busy');
    clearLink.hidden = input.value.trim() === '';
    setStatus('Menunggu pencarian...');
    debounceTimer = window.setTimeout(search, 300);
  });

  form.addEventListener('submit', (event) => {
    event.preventDefault();
    window.clearTimeout(debounceTimer);
    search();
  });

  clearLink.addEventListener('click', (event) => {
    event.preventDefault();
    input.value = '';
    window.clearTimeout(debounceTimer);
    search();
    input.focus();
  });
});
