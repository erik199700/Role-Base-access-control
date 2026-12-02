const deleteDialog = document.getElementById('deleteDialog');

if (deleteDialog instanceof HTMLDialogElement) {
  const entityText = deleteDialog.querySelector('#deleteEntity');
  const targetName = deleteDialog.querySelector('#deleteTargetName');
  const message = deleteDialog.querySelector('#deleteMessage');
  const cancelButton = deleteDialog.querySelector('[data-delete-cancel]');
  const confirmButton = deleteDialog.querySelector('[data-delete-confirm-submit]');
  let pendingForm = null;
  let approvedForm = null;

  document.addEventListener('submit', (event) => {
    const form = event.target;

    if (!(form instanceof HTMLFormElement) || !form.hasAttribute('data-delete-confirm')) {
      return;
    }

    if (approvedForm === form) {
      // Form yang sudah dikonfirmasi dibiarkan submit sekali tanpa membuka dialog lagi.
      approvedForm = null;
      return;
    }

    event.preventDefault();
    pendingForm = form;
    entityText.textContent = form.dataset.confirmEntity || 'data';
    targetName.textContent = form.dataset.confirmName || '';
    message.textContent = form.dataset.confirmMessage || 'Tindakan ini tidak dapat dibatalkan.';
    deleteDialog.showModal();
  });

  cancelButton.addEventListener('click', () => deleteDialog.close());

  confirmButton.addEventListener('click', () => {
    if (!pendingForm) {
      return;
    }

    const form = pendingForm;
    pendingForm = null;
    deleteDialog.close();
    // Tandai submit berikutnya sebagai persetujuan agar listener submit tidak berulang.
    approvedForm = form;
    form.requestSubmit();
    approvedForm = null;
  });

  deleteDialog.addEventListener('click', (event) => {
    if (event.target === deleteDialog) {
      deleteDialog.close();
    }
  });

  deleteDialog.addEventListener('close', () => {
    pendingForm = null;
  });
}
