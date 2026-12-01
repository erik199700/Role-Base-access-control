import './password-toggle';
import './submit-loading';
import './toast';

 (() => {
    const root = document.documentElement;
    const $ = (id) => document.getElementById(id);

    const THEME_KEY = "admin-panel-theme";
    const THEMES = ["light", "dark", "system"];
    const systemTheme = matchMedia("(prefers-color-scheme: dark)");

    /* ---------- Sinkronisasi Tema ---------- */
    const readTheme = () => {
      try {
        const saved = localStorage.getItem(THEME_KEY);
        return THEMES.includes(saved) ? saved : "light";
      } catch {
        return "light";
      }
    };

    const saveTheme = (preference) => {
      try {
        localStorage.setItem(THEME_KEY, preference);
      } catch {}
    };

    const themeButtons = document.querySelectorAll("[data-theme-choice]");
    let themePreference = readTheme();

    function applyTheme(preference, {
      persist = false
    } = {}) {
      themePreference = preference;
      const resolved = preference === "system" ?
        (systemTheme.matches ? "dark" : "light") :
        preference;

      root.setAttribute("data-theme", resolved);
      root.setAttribute("data-bs-theme", resolved);

      themeButtons.forEach((btn) => {
        const selected = btn.dataset.themeChoice === preference;
        btn.classList.toggle("is-selected", selected);
        btn.setAttribute("aria-pressed", String(selected));
      });

      if (persist) saveTheme(preference);
    }

    themeButtons.forEach((btn) => {
      btn.addEventListener("click", () =>
        applyTheme(btn.dataset.themeChoice, {
          persist: true
        })
      );
    });

    systemTheme.addEventListener("change", () => {
      if (themePreference === "system") applyTheme("system");
    });

    applyTheme(themePreference);

    /* ---------- Indikator Kekuatan Password ---------- */
    const passwordInput = $("password");
    const meterBarsEl = $("meterBars");
    const meterLabel = $("meterLabel");

    if (passwordInput && meterBarsEl) {
      const meterBars = meterBarsEl.children;

      function updatePasswordStrength(value) {
        if (!value) {
          Array.from(meterBars).forEach((bar) => (bar.style.background = ""));
          if (meterLabel) {
            meterLabel.textContent = "Kosong";
            meterLabel.style.color = "";
          }
          return;
        }

        let score = 0;
        if (value.length >= 12) score++;
        if (/[A-Z]/.test(value) && /[a-z]/.test(value)) score++;
        if (/\d/.test(value)) score++;
        if (/[^A-Za-z0-9]/.test(value)) score++;
        score = Math.max(1, score);

        const levels = [{
            label: "Lemah",
            color: "var(--danger)"
          },
          {
            label: "Cukup",
            color: "var(--warning)"
          },
          {
            label: "Bagus",
            color: "var(--accent)"
          },
          {
            label: "Kuat",
            color: "var(--success)"
          }
        ];
        const current = levels[score - 1];

        Array.from(meterBars).forEach((bar, idx) => {
          bar.style.background = idx < score ? current.color : "";
        });
        if (meterLabel) {
          meterLabel.textContent = current.label;
          meterLabel.style.color = current.color;
        }
      }

      passwordInput.addEventListener("input", () => {
        updatePasswordStrength(passwordInput.value);
      });
    }

  })();

  // toast 
  
  // end 
