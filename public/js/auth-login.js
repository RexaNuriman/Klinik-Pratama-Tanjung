document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("loginForm");
    const usernameInput = document.getElementById("username");
    const passwordInput = document.getElementById("password");
    const usernameError = document.getElementById("usernameError");
    const passwordError = document.getElementById("passwordError");
    const togglePasswordBtn = document.getElementById("togglePassword");
    const eyeIcon = document.getElementById("eyeIcon");
    const submitBtn = document.getElementById("submitBtn");

    if (!form) return;

    const setFieldError = (input, errorEl, message) => {
        const box = input.closest(".input-box");
        if (message) {
            box?.classList.add("is-error");
            errorEl.textContent = message;
            return false;
        }
        box?.classList.remove("is-error");
        errorEl.textContent = "";
        return true;
    };

    togglePasswordBtn?.addEventListener("click", () => {
        const isPassword = passwordInput.type === "password";
        passwordInput.type = isPassword ? "text" : "password";
        togglePasswordBtn.setAttribute("aria-pressed", String(isPassword));

        if (eyeIcon) {
            eyeIcon.setAttribute("width", "22");
            eyeIcon.setAttribute("height", "22");
            eyeIcon.innerHTML = isPassword
                ? '<path d="M3 3l18 18M10.6 10.6a2 2 0 002.8 2.8M9.9 5.2A10.9 10.9 0 0112 5.5c6 0 9.5 6.5 9.5 6.5a17.6 17.6 0 01-4.1 4.8M6.6 6.6A17.4 17.4 0 002.5 12s3.5 6.5 9.5 6.5a9.7 9.7 0 004.2-.9" stroke-linecap="round"/>'
                : '<path d="M2.5 12s3.5-6.5 9.5-6.5 9.5 6.5 9.5 6.5-3.5 6.5-9.5 6.5-9.5-6.5-9.5-6.5z"/><circle cx="12" cy="12" r="3"/>';
        }
    });

    usernameInput?.addEventListener("input", () => {
        if (usernameInput.value.trim() !== "") {
            setFieldError(usernameInput, usernameError, "");
        }
    });

    passwordInput?.addEventListener("input", () => {
        if (passwordInput.value !== "") {
            setFieldError(passwordInput, passwordError, "");
        }
    });

    form.addEventListener("submit", (e) => {
        const usernameVal = usernameInput.value.trim();
        const passwordVal = passwordInput.value;

        const okUser = setFieldError(
            usernameInput,
            usernameError,
            usernameVal === "" ? "Username wajib diisi." : "",
        );
        const okPass = setFieldError(
            passwordInput,
            passwordError,
            passwordVal === "" ? "Password wajib diisi." : "",
        );

        if (!okUser || !okPass) {
            e.preventDefault();
            (!okUser ? usernameInput : passwordInput).focus();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = "Memproses...";
    });
});
