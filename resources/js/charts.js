import Chart from 'chart.js/auto';

/**
 * Pattern "pending charts" :
 * - Les vues Blade poussent leurs configs dans window.__pendingCharts avant que ce module s'exécute
 * - Ce module les consomme dès qu'il est prêt (scripts ESM sont différés mais le DOM est déjà parsé)
 * - Après init, window.__pendingCharts est remplacé par un proxy qui crée immédiatement
 */
function initPending() {
    (window.__pendingCharts || []).forEach(({ id, type, data, options }) => {
        const canvas = document.getElementById(id);
        if (canvas) new Chart(canvas, { type, data, options });
    });

    // Proxy pour les charts définis après l'init (navigation SPA, etc.)
    window.__pendingCharts = {
        push({ id, type, data, options }) {
            const canvas = document.getElementById(id);
            if (canvas) new Chart(canvas, { type, data, options });
        },
    };
}

// Les modules ESM s'exécutent après le parsing HTML → DOM prêt, inline scripts déjà exécutés
if (document.readyState === 'loading') {
    document.addEventListener('DOMContentLoaded', initPending);
} else {
    initPending();
}
