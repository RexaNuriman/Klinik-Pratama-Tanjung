document.addEventListener("DOMContentLoaded", () => {
    const notifBtn     = document.getElementById("notifBtn");
    const notifPanel   = document.getElementById("notifPanel");
    const markReadBtn  = document.getElementById("markReadBtn");
    const searchInput  = document.getElementById("doctorSearch");
    const poliButtons  = Array.from(document.querySelectorAll(".dash-poli"));
    const resetPoliBtn = document.getElementById("resetPoliBtn");
    const sectionTitle = document.getElementById("doctorSectionTitle");
    const doctorCards  = Array.from(document.querySelectorAll("#doctorList .dash-doc[data-poli]"));
    const emptyState   = document.getElementById("searchEmptyState");

    let activePoli = "";

    const poliLabels = {
        umum: "Poli Umum",
        gigi: "Poli Gigi",
        kia:  "Poli KIA",
        lab:  "Laboratorium",
    };

    const applyFilters = () => {
        const keyword = (searchInput?.value || "").trim().toLowerCase();
        let visibleCount = 0;

        doctorCards.forEach((card) => {
            const cardPoli = (card.dataset.poli || "").toLowerCase();
            const haystack = (card.dataset.search || "").toLowerCase();
            const matchPoli  = !activePoli || cardPoli === activePoli;
            const matchQuery = !keyword || haystack.includes(keyword);
            const show = matchPoli && matchQuery;

            card.style.display = show ? "" : "none";
            if (show) visibleCount += 1;
        });

        if (resetPoliBtn) resetPoliBtn.hidden = !activePoli;
        if (sectionTitle) {
            sectionTitle.textContent = activePoli
                ? `Jadwal Dokter • ${poliLabels[activePoli] || activePoli}`
                : "Jadwal Dokter Hari Ini";
        }
        if (emptyState) emptyState.hidden = visibleCount > 0;
    };

    notifBtn?.addEventListener("click", (e) => {
        e.stopPropagation();
        if (!notifPanel) return;
        const isOpen = !notifPanel.hidden;
        notifPanel.hidden = isOpen;
        notifBtn.setAttribute("aria-expanded", String(!isOpen));
    });

    document.addEventListener("click", (e) => {
        if (!notifPanel || notifPanel.hidden) return;
        if (!notifPanel.contains(e.target) && !notifBtn?.contains(e.target)) {
            notifPanel.hidden = true;
            notifBtn?.setAttribute("aria-expanded", "false");
        }
    });

    markReadBtn?.addEventListener("click", () => {
        document.getElementById("notifDot")?.remove();
        notifBtn?.setAttribute("data-unread", "0");
        notifBtn?.setAttribute("aria-label", "Notifikasi");
        document.querySelectorAll(".dash-notif-panel__item.is-unread").forEach((el) => {
            el.classList.remove("is-unread");
        });
    });

    poliButtons.forEach((btn) => {
        btn.addEventListener("click", () => {
            const clickedPoli = (btn.dataset.poli || "").toLowerCase();
            activePoli = activePoli === clickedPoli ? "" : clickedPoli;

            poliButtons.forEach((b) => {
                b.classList.toggle("is-active", (b.dataset.poli || "").toLowerCase() === activePoli);
            });

            applyFilters();
        });
    });

    resetPoliBtn?.addEventListener("click", () => {
        activePoli = "";
        poliButtons.forEach((b) => b.classList.remove("is-active"));
        applyFilters();
    });

    searchInput?.addEventListener("input", applyFilters);
});