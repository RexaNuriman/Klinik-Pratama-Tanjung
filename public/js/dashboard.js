document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("doctorSearch");
    const searchEmpty = document.getElementById("searchEmptyState");
    const poliButtons = document.querySelectorAll(".dash-poli[data-poli]");
    const doctorCards = document.querySelectorAll(
        "#doctorList .dash-doc[data-poli]",
    );
    const sectionTitle = document.getElementById("doctorSectionTitle");
    const resetPoliBtn = document.getElementById("resetPoliBtn");
    const notifBtn = document.getElementById("notifBtn");
    const notifPanel = document.getElementById("notifPanel");
    const markReadBtn = document.getElementById("markReadBtn");
    const notifDot = document.getElementById("notifDot");
    const bottomNav = document.getElementById("bottomNav");

    const poliLabels = {
        umum: "Poli Umum",
        gigi: "Poli Gigi",
        kia: "KIA",
        lab: "Laboratorium",
    };

    let activePoli = null;

    function applyDoctorFilters() {
        const q = (searchInput ? searchInput.value : "").trim().toLowerCase();
        let visible = 0;

        doctorCards.forEach((card) => {
            const cardPoli = card.dataset.poli || "";
            const hay = card.dataset.search || "";
            const matchPoli = !activePoli || cardPoli === activePoli;
            const matchQuery = !q || hay.includes(q);
            const ok = matchPoli && matchQuery;

            card.style.display = ok ? "" : "none";
            if (ok) visible += 1;
        });

        if (sectionTitle) {
            sectionTitle.textContent = activePoli
                ? `Jadwal Dokter - ${poliLabels[activePoli] || activePoli}`
                : "Jadwal Dokter Hari Ini";
        }

        if (resetPoliBtn) {
            resetPoliBtn.hidden = !activePoli;
        }

        if (searchEmpty) {
            searchEmpty.hidden = !(doctorCards.length > 0 && visible === 0);
        }
    }

    poliButtons.forEach((btn) => {
        btn.classList.remove("is-active");
        btn.addEventListener("click", () => {
            const clickedPoli = btn.dataset.poli || null;
            activePoli = activePoli === clickedPoli ? null : clickedPoli;

            poliButtons.forEach((b) => {
                b.classList.toggle(
                    "is-active",
                    (b.dataset.poli || null) === activePoli,
                );
            });

            applyDoctorFilters();
        });
    });

    if (resetPoliBtn) {
        resetPoliBtn.addEventListener("click", () => {
            activePoli = null;
            poliButtons.forEach((b) => b.classList.remove("is-active"));
            applyDoctorFilters();
        });
    }

    if (searchInput) {
        searchInput.addEventListener("input", applyDoctorFilters);
    }

    if (notifBtn && notifPanel) {
        notifBtn.addEventListener("click", (e) => {
            e.stopPropagation();
            const willOpen = notifPanel.hidden;
            notifPanel.hidden = !willOpen;
            notifBtn.setAttribute("aria-expanded", String(willOpen));
        });

        document.addEventListener("click", (e) => {
            if (
                !notifPanel.contains(e.target) &&
                !notifBtn.contains(e.target)
            ) {
                notifPanel.hidden = true;
                notifBtn.setAttribute("aria-expanded", "false");
            }
        });
    }

    if (markReadBtn && notifDot) {
        markReadBtn.addEventListener("click", () => notifDot.remove());
    }

    let lastY = window.scrollY;
    window.addEventListener(
        "scroll",
        () => {
            if (!bottomNav || (notifPanel && !notifPanel.hidden)) return;
            const y = window.scrollY;
            if (y > lastY && y > 90) {
                bottomNav.classList.add("is-hidden");
            } else if (y < lastY) {
                bottomNav.classList.remove("is-hidden");
            }
            lastY = y;
        },
        { passive: true },
    );

    applyDoctorFilters();
});
