document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("registerForm");
    if (!form) return;

    const nameEl = document.getElementById("name");
    const nikEl = document.getElementById("nik");
    const emailEl = document.getElementById("email");
    const phoneEl = document.getElementById("phone");
    const passEl = document.getElementById("password");
    const confirmEl = document.getElementById("password_confirmation");
    const termsEl = document.getElementById("terms");
    const submitBtn = document.getElementById("registerSubmitBtn");

    const setErr = (input, errorId, msg) => {
        const errEl = document.getElementById(errorId);
        const target = input?.closest(".reg-input-wrap") || input;
        if (target) target.classList.toggle("is-error", Boolean(msg));
        if (errEl) errEl.textContent = msg || "";
        return !msg;
    };

    document.querySelectorAll(".reg-toggle").forEach((btn) => {
        btn.addEventListener("click", () => {
            const input = document.getElementById(btn.dataset.target);
            if (!input) return;
            const show = input.type === "password";
            input.type = show ? "text" : "password";
            btn.setAttribute("aria-pressed", String(show));

            const svg = btn.querySelector("svg");
            if (svg) {
                svg.setAttribute("width", "22");
                svg.setAttribute("height", "22");
                svg.innerHTML = show
                    ? '<path d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A10.9 10.9 0 0112 5.5c6 0 9.5 6.5 9.5 6.5a17.6 17.6 0 01-4.1 4.8M6.6 6.6A17.4 17.4 0 002.5 12s3.5 6.5 9.5 6.5a9.7 9.7 0 004.2-.9" stroke-linecap="round"/>'
                    : '<path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5-9.5-6.5-9.5-6.5z"/><circle cx="12" cy="12" r="3"/>';
            }
        });
    });

    nikEl?.addEventListener("input", () => {
        nikEl.value = nikEl.value.replace(/\D/g, "").slice(0, 16);
        setErr(nikEl, "nikError", "");
    });

    phoneEl?.addEventListener("input", () => {
        phoneEl.value = phoneEl.value.replace(/[^\d+]/g, "");
        setErr(phoneEl, "phoneError", "");
    });

    [nameEl, emailEl, passEl, confirmEl].forEach((el) => {
        el?.addEventListener("input", () => {
            const map = {
                name: "nameError",
                email: "emailError",
                password: "passwordError",
                password_confirmation: "passwordConfirmationError",
            };
            setErr(el, map[el.id], "");
        });
    });

    termsEl?.addEventListener("change", () => setErr(null, "termsError", ""));

    form.addEventListener("submit", (e) => {
        const okName = setErr(
            nameEl,
            "nameError",
            nameEl.value.trim() ? "" : "Nama lengkap wajib diisi.",
        );
        const nikVal = nikEl.value.trim();
        const okNik = setErr(
            nikEl,
            "nikError",
            !nikVal
                ? "NIK wajib diisi."
                : /^\d{16}$/.test(nikVal)
                  ? ""
                  : "NIK harus 16 digit angka.",
        );
        const emailVal = emailEl.value.trim();
        const okEmail = setErr(
            emailEl,
            "emailError",
            !emailVal
                ? "Email wajib diisi."
                : /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)
                  ? ""
                  : "Format email tidak valid.",
        );
        const phoneVal = phoneEl.value.trim();
        const okPhone = setErr(
            phoneEl,
            "phoneError",
            phoneVal.length >= 10 ? "" : "Nomor telepon minimal 10 digit.",
        );
        const okPass = setErr(
            passEl,
            "passwordError",
            passEl.value.length >= 8 ? "" : "Kata sandi minimal 8 karakter.",
        );
        const okConfirm = setErr(
            confirmEl,
            "passwordConfirmationError",
            confirmEl.value === passEl.value
                ? ""
                : "Konfirmasi kata sandi tidak cocok.",
        );
        const okTerms = setErr(
            null,
            "termsError",
            termsEl.checked ? "" : "Centang persetujuan terlebih dahulu.",
        );

        if (
            !okName ||
            !okNik ||
            !okEmail ||
            !okPhone ||
            !okPass ||
            !okConfirm ||
            !okTerms
        ) {
            e.preventDefault();
            const firstInvalid =
                form.querySelector(".is-error") || (!okTerms ? termsEl : null);
            firstInvalid?.scrollIntoView({
                behavior: "smooth",
                block: "center",
            });
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = "Mendaftarkan...";
    });
});
