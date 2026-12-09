// CINTRACE Space Visibility Frontend Helpers
window.CINTRACE = window.CargoTrace = {
    toggleModal(id, open = true) {
        const el = document.getElementById(id);
        if (!el) return;
        if (open) {
            el.classList.remove('hidden');
            el.classList.add('flex');
        } else {
            el.classList.add('hidden');
            el.classList.remove('flex');
        }
    }
};
