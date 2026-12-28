document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("otpForm");
    const inputs = Array.from(document.querySelectorAll(".otp-digit"));
    const hiddenCode = document.getElementById("otpValue");
    const otpError = document.getElementById("otpError");
    const submitBtn = document.getElementById("otpSubmitBtn");
    const copyOtpBtn = document.getElementById("copyOtpBtn");
    const resendBtn = document.getElementById("resendBtn");
    const cooldownEl = document.getElementById("cooldownSec");

    if (!form || inputs.length === 0) return;

    const OTP_LENGTH = inputs.length;

    const syncCode = () => {
        const value = inputs.map((el) => el.value.replace(/\D/g, "")).join("");
        if (hiddenCode) hiddenCode.value = value;
        return value;
    };

    const setError = (msg) => {
        inputs.forEach((el) => el.classList.toggle("is-error", Boolean(msg)));
        if (otpError) otpError.textContent = msg || "";
    };

    const fillCode = (rawCode) => {
        const code = (rawCode || "").replace(/\D/g, "").slice(0, OTP_LENGTH);
        if (!code) return;
        inputs.forEach((el, i) => {
            el.value = code[i] || "";
        });
        syncCode();
        setError("");
        inputs[Math.min(code.length, OTP_LENGTH) - 1]?.focus();
    };

    if (hiddenCode && hiddenCode.value) {
        fillCode(hiddenCode.value);
    }

    copyOtpBtn?.addEventListener("click", () => {
        const code = (copyOtpBtn.dataset.code || "")
            .replace(/\D/g, "")
            .slice(0, OTP_LENGTH);
        if (!code) return;
        fillCode(code);
        navigator.clipboard?.writeText(code).catch(() => {});
        const prevText = copyOtpBtn.textContent;
        copyOtpBtn.textContent = "Tersalin";
        setTimeout(() => {
            copyOtpBtn.textContent = prevText || "Salin";
        }, 1200);
    });

    inputs.forEach((input, idx) => {
        input.addEventListener("input", () => {
            input.value = input.value.replace(/\D/g, "").slice(0, 1);
            if (input.value && idx < OTP_LENGTH - 1) {
                inputs[idx + 1].focus();
            }
            const code = syncCode();
            if (code.length > 0) setError("");
        });

        input.addEventListener("keydown", (e) => {
            if (e.key === "Backspace" && !input.value && idx > 0) {
                inputs[idx - 1].focus();
            }
        });

        input.addEventListener("paste", (e) => {
            e.preventDefault();
            fillCode(e.clipboardData?.getData("text") || "");
        });
    });

    form.addEventListener("submit", (e) => {
        const code = syncCode();
        if (code.length !== OTP_LENGTH) {
            e.preventDefault();
            setError(`Masukkan ${OTP_LENGTH} digit kode verifikasi.`);
            const emptyIdx = inputs.findIndex((el) => !el.value);
            inputs[emptyIdx >= 0 ? emptyIdx : 0].focus();
            return;
        }
        submitBtn.disabled = true;
        submitBtn.textContent = "Memverifikasi...";
    });

    if (resendBtn && cooldownEl) {
        let remaining = Number(resendBtn.dataset.cooldown || 60);
        resendBtn.disabled = true;

        const timer = setInterval(() => {
            remaining -= 1;
            if (remaining <= 0) {
                clearInterval(timer);
                resendBtn.disabled = false;
                resendBtn.textContent = "Kirim Ulang";
                return;
            }
            cooldownEl.textContent = String(remaining);
        }, 1000);
    }
});
