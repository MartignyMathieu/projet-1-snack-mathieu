// Petites améliorations : l'application fonctionne aussi sans JavaScript.
document.addEventListener('DOMContentLoaded', () => {
    // Confirmation avant de retirer un plat de la carte
    document.querySelectorAll('form[data-confirmer]').forEach((form) => {
        form.addEventListener('submit', (e) => {
            if (!window.confirm(form.dataset.confirmer)) {
                e.preventDefault();
            }
        });
    });

    // « Aucun allergène » décoche les autres allergènes, et inversement
    const aucun = document.querySelector('input[name="aucun_allergene"]');
    const autres = document.querySelectorAll('input[name="allergenes[]"]');
    if (aucun) {
        aucun.addEventListener('change', () => {
            if (aucun.checked) autres.forEach((c) => { c.checked = false; });
        });
        autres.forEach((c) => c.addEventListener('change', () => {
            if (c.checked) aucun.checked = false;
        }));
    }

    // Garde la position dans le menu après un clic sur + ou −
    const ancre = window.location.hash;
    if (ancre.startsWith('#plat-')) {
        const carte = document.querySelector(ancre);
        if (carte) carte.scrollIntoView({ block: 'center' });
    }
});
