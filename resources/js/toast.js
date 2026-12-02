function showToast(type, message) {
  const container = document.getElementById('toastContainer');

  if (!container || !message) {
    return;
  }

  const settings = {
    success: {
      title: 'Berhasil',
      icon: 'bi-check-circle-fill',
    },
    error: {
      title: 'Gagal',
      icon: 'bi-x-circle-fill',
    },
    warning: {
      title: 'Perhatian',
      icon: 'bi-exclamation-triangle-fill',
    },
  };

  const config = settings[type] || settings.error;
  const toast = document.createElement('div');
  toast.className = `custom-toast ${type}`;
  toast.innerHTML = `
    <div class="toast-icon">
      <i class="bi ${config.icon}"></i>
    </div>
    <div class="toast-content">
      <strong>${config.title}</strong>
      <span></span>
    </div>
    <button class="toast-close" type="button" aria-label="Tutup notifikasi">
      <i class="bi bi-x" aria-hidden="true"></i>
    </button>
    <div class="toast-progress"></div>
  `;

  // Pesan berasal dari flash/validasi server, masukkan sebagai teks dan bukan markup HTML.
  toast.querySelector('.toast-content span').textContent = message;
  container.appendChild(toast);

  let timer;

  const close = () => {
    if (!toast.isConnected) {
      return;
    }

    clearTimeout(timer);
    toast.style.animation = 'toastOut .2s ease forwards';
    setTimeout(() => toast.remove(), 200);
  };

  toast.querySelector('.toast-close').addEventListener('click', close);
  timer = setTimeout(close, 5000);
}

document.addEventListener('DOMContentLoaded', () => {
  const toastData = document.getElementById('toast-data');

  if (!toastData) {
    return;
  }

  if (toastData.dataset.success) {
    showToast('success', toastData.dataset.success);
  }

  if (toastData.dataset.error) {
    showToast('error', toastData.dataset.error);
  }

  if (toastData.dataset.warning) {
    showToast('warning', toastData.dataset.warning);
  }

  document.querySelectorAll('[data-validation-error]').forEach((error) => {
    const message = error.textContent.trim();

    if (message) {
      showToast('error', message);
    }
  });
});
