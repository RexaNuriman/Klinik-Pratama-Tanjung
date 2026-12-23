document.addEventListener("DOMContentLoaded", () => {
    document.querySelectorAll("[data-toggle-password]").forEach((btn) => {
        btn.addEventListener("click", () => {
            const target = document.getElementById(btn.dataset.togglePassword);
            if (!target) return;
            target.type = target.type === "password" ? "text" : "password";
        });
    });

    const cells = Array.from(document.querySelectorAll(".otp-cell"));
    cells.forEach((cell, idx) => {
        cell.addEventListener("input", () => {
            cell.value = cell.value.replace(/\D/g, "").slice(0, 1);
            if (cell.value && idx < cells.length - 1) {
                cells[idx + 1].focus();
            }
        });

        cell.addEventListener("keydown", (e) => {
            if (e.key === "Backspace" && !cell.value && idx > 0) {
                cells[idx - 1].focus();
            }
        });

        cell.addEventListener("paste", (e) => {
            const raw = (e.clipboardData?.getData("text") || "")
                .replace(/\D/g, "")
                .slice(0, cells.length);
            if (!raw) return;
            e.preventDefault();
            raw.split("").forEach((ch, i) => {
                cells[i].value = ch;
            });
            cells[Math.min(raw.length, cells.length - 1)].focus();
        });
    });
});
