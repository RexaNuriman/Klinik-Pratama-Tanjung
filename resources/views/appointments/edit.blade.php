<script>
    const poliSelect = document.getElementById('poli');
    const dokterSelect = document.getElementById('dokter');
    const allDokterOptions = Array.from(dokterSelect.options);

    function filterDokter(selectedDokter = null) {
        const selectedPoli = poliSelect.value;
        dokterSelect.innerHTML = '';

        allDokterOptions
            .filter(option => option.dataset.poli === selectedPoli)
            .forEach(option => {
                const clonedOption = option.cloneNode(true);
                if (selectedDokter && clonedOption.value === selectedDokter) {
                    clonedOption.selected = true;
                }
                dokterSelect.appendChild(clonedOption);
            });
    }

    poliSelect.addEventListener('change', () => filterDokter());
    filterDokter("{{ old('dokter', $appointment->dokter) }}");
</script>