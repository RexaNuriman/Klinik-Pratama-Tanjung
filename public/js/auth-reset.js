document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("resetPasswordForm");
    const passwordInput = document.getElementById("password");
    const confirmInput = document.getElementById("passwordConfirmation");
    const passwordError = document.getElementById("passwordError");
    const confirmError = document.getElementById("confirmError");
    const submitBtn = document.getElementById("resetSubmitBtn");

    document.querySelectorAll(".toggle-password").forEach((btn) => {
        btn.addEventListener("click", () => {
            const target = document.getElementById(btn.dataset.target || "");
            if (!target) return;
            const isHidden = target.type === "password";
            target.type = isHidden ? "text" : "password";
            btn.classList.toggle("is-visible", isHidden);
            btn.setAttribute("aria-pressed", String(isHidden));
            btn.setAttribute(
                "aria-label",
                isHidden ? "Sembunyikan password" : "Tampilkan password",
            );
        });
    });

    if (!form || !passwordInput || !confirmInput) return;

    const clearErrors = () => {
        passwordInput.classList.remove("is-error");
        confirmInput.classList.remove("is-error");
        if (passwordError) passwordError.textContent = "";
        if (confirmError) confirmError.textContent = "";
    };

    passwordInput.addEventListener("input", clearErrors);
    confirmInput.addEventListener("input", clearErrors);

    form.addEventListener("submit", (e) => {
        clearErrors();

        const pw = passwordInput.value;
        const confirm = confirmInput.value;

        if (pw.length < 8) {
            e.preventDefault();
            passwordInput.classList.add("is-error");
            if (passwordError)
                passwordError.textContent = "Password minimal 8 karakter.";
            passwordInput.focus();
            return;
        }

        if (pw !== confirm) {
            e.preventDefault();
            confirmInput.classList.add("is-error");
            if (confirmError)
                confirmError.textContent = "Konfirmasi password tidak sama.";
            confirmInput.focus();
            return;
        }

        if (submitBtn) {
            submitBtn.disabled = true;
            submitBtn.textContent = "Menyimpan...";
        }
    });
});
