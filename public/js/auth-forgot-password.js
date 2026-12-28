document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("forgotPasswordForm");
    const emailInput = document.getElementById("email");
    const emailError = document.getElementById("emailError");
    const submitBtn = document.getElementById("forgotSubmitBtn");

    if (!form) return;

    const setError = (message) => {
        const box = emailInput?.closest(".input-box");
        if (message) {
            box?.classList.add("is-error");
            if (emailError) emailError.textContent = message;
            return false;
        }
        box?.classList.remove("is-error");
        if (emailError) emailError.textContent = "";
        return true;
    };

    emailInput?.addEventListener("input", () => {
        if (emailInput.value.trim() !== "") {
            setError("");
        }
    });

    form.addEventListener("submit", (e) => {
        const emailVal = emailInput.value.trim();
        let message = "";

        if (emailVal === "") {
            message = "Email wajib diisi.";
        } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(emailVal)) {
            message = "Format email tidak valid.";
        }

        if (!setError(message)) {
            e.preventDefault();
            emailInput.focus();
            return;
        }

        submitBtn.disabled = true;
        submitBtn.textContent = "Mengirim...";
    });
});