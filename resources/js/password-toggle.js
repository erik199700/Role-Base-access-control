document.querySelectorAll("[data-toggle-target]").forEach((button) => {
  const target = document.getElementById(button.dataset.toggleTarget);

  if (!(target instanceof HTMLInputElement)) return;

  button.addEventListener("click", () => {
    const isHidden = target.type === "password";
    const label = button.dataset.toggleLabel || "kata sandi";
    const icon = button.querySelector("i");

    target.type = isHidden ? "text" : "password";
    button.setAttribute("aria-pressed", String(isHidden));
    button.setAttribute(
      "aria-label",
      `${isHidden ? "Sembunyikan" : "Tampilkan"} ${label}`
    );

    if (icon) {
      icon.className = isHidden ? "bi bi-eye-slash" : "bi bi-eye";
    }

    target.focus();
  });
});
