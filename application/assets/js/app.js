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

    // Boutons + et − du menu : mise à jour sans recharger la page.
    // Sans JavaScript, le formulaire fonctionne quand même (rechargement classique).
    document.addEventListener('submit', async (e) => {
        const form = e.target.closest('form.selecteur');
        if (!form || !window.fetch || !window.DOMParser) return;
        e.preventDefault();
        const bouton = e.submitter;
        const donnees = new FormData(form);
        if (bouton && bouton.name) donnees.set(bouton.name, bouton.value);
        const plat = donnees.get('plat');
        const action = donnees.get('action');
        form.querySelectorAll('button').forEach((b) => { b.disabled = true; });
        try {
            const reponse = await fetch(form.getAttribute('action'), { method: 'POST', body: donnees, credentials: 'same-origin' });
            if (!reponse.ok) throw new Error(reponse.status);
            const page = new DOMParser().parseFromString(await reponse.text(), 'text/html');
            ['.menu-colonnes', '.barre-bas'].forEach((sel) => {
                const neuf = page.querySelector(sel);
                const actuel = document.querySelector(sel);
                if (neuf && actuel) actuel.replaceWith(neuf);
            });
            // Rend le focus au même bouton pour la navigation au clavier
            const meme = document.querySelector(`#plat-${plat} button[value="${action}"]`);
            if (meme && !meme.disabled) meme.focus({ preventScroll: true });
            else {
                const autre = document.querySelector(`#plat-${plat} button:not([disabled])`);
                if (autre) autre.focus({ preventScroll: true });
            }
        } catch (err) {
            // En cas de souci réseau, envoi classique du formulaire
            const champ = document.createElement('input');
            champ.type = 'hidden';
            champ.name = 'action';
            champ.value = action;
            form.appendChild(champ);
            HTMLFormElement.prototype.submit.call(form);
        }
    });

    // Téléphone : garde seulement chiffres, espaces et +, et regroupe les chiffres pendant la saisie
    document.querySelectorAll('input[data-telephone]').forEach((champ) => {
        champ.addEventListener('input', () => {
            const brut = champ.value.replace(/[^\d+]/g, '');
            if (brut.startsWith('+') || brut.startsWith('00')) {
                champ.value = brut.replace(/(?!^)\+/g, '');
                return;
            }
            const c = brut.replace(/\D/g, '').slice(0, 10);
            const reunion = /^0(262|263|269|692|693|639)/.test(c);
            const groupes = reunion
                ? [c.slice(0, 4), c.slice(4, 6), c.slice(6, 8), c.slice(8, 10)]
                : [c.slice(0, 2), c.slice(2, 4), c.slice(4, 6), c.slice(6, 8), c.slice(8, 10)];
            champ.value = groupes.filter(Boolean).join(' ');
        });
    });

    // Garde la position dans le menu après un clic sur + ou −
    const ancre = window.location.hash;
    if (ancre.startsWith('#plat-')) {
        const carte = document.querySelector(ancre);
        if (carte) carte.scrollIntoView({ block: 'center' });
    }
});
