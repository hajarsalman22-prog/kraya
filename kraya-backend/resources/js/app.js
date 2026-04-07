import './bootstrap';
/**
 * KRAYA — Plateforme Colocation Étudiante
 * Fichier  : public/js/app.js
 * Description : Fonctions JavaScript globales
 *               (thème, couleur, toast, son, modals)
 */

/* ════════════════════════════════════════════════════════════
   THÈME — applique dark/light selon la session ou le système
════════════════════════════════════════════════════════════ */

(function applyStoredTheme() {
  const theme = document.documentElement.dataset.theme ||
                document.body.dataset.theme ||
                localStorage.getItem('kraya_theme') || 'light';

  const prefersDark = window.matchMedia('(prefers-color-scheme: dark)').matches;

  if (theme === 'dark' || (theme === 'auto' && prefersDark)) {
    document.body.classList.add('dark');
  }

  // Écoute les changements système en mode auto
  window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', e => {
    if (localStorage.getItem('kraya_theme') === 'auto') {
      document.body.classList.toggle('dark', e.matches);
    }
  });
})();

/* ════════════════════════════════════════════════════════════
   COULEUR PRINCIPALE — applique la couleur CSS stockée
════════════════════════════════════════════════════════════ */

(function applyStoredColor() {
  const color = document.documentElement.dataset.primaryColor ||
                localStorage.getItem('kraya_primary_color') || '#0EA5E9';
  setPrimaryColor(color);
})();

/**
 * Applique dynamiquement la couleur primaire via CSS variables.
 * @param {string} hex — Couleur hexadécimale (ex: '#0EA5E9')
 */
function setPrimaryColor(hex) {
  const r = parseInt(hex.slice(1, 3), 16);
  const g = parseInt(hex.slice(3, 5), 16);
  const b = parseInt(hex.slice(5, 7), 16);
  document.documentElement.style.setProperty('--primary', hex);
  document.documentElement.style.setProperty('--primary-faded', `rgba(${r},${g},${b},0.1)`);
  localStorage.setItem('kraya_primary_color', hex);
}

/* ════════════════════════════════════════════════════════════
   TOAST — notification temporaire (succès / erreur)
════════════════════════════════════════════════════════════ */

/**
 * Affiche un toast de notification.
 * @param {string} message  — Texte à afficher
 * @param {'success'|'error'} type — Type de notification
 */
function showToast(message, type = 'success') {
  const el = document.getElementById('toast');
  if (!el) return;

  el.style.background = type === 'error' ? 'var(--danger)' : 'var(--success)';
  el.innerHTML = `<span style="font-size:18px">${type === 'error' ? '✕' : '✓'}</span> ${message}`;
  el.classList.add('show');

  setTimeout(() => el.classList.remove('show'), 3000);
}

// Affiche automatiquement le toast si un message de session existe
document.addEventListener('DOMContentLoaded', () => {
  const toast = document.getElementById('session-toast-data');
  if (toast) {
    const { message, type } = toast.dataset;
    if (message) showToast(message, type || 'success');
  }
});

/* ════════════════════════════════════════════════════════════
   SON — joue une notification sonore
════════════════════════════════════════════════════════════ */

/**
 * Joue un son de notification via WebAudio API.
 * @param {'default'|'chime'|'bell'|'pop'|'none'} soundName
 */
function playSound(soundName) {
  if (!soundName || soundName === 'none') return;

  try {
    const ctx  = new (window.AudioContext || window.webkitAudioContext)();
    const osc  = ctx.createOscillator();
    const gain = ctx.createGain();

    osc.connect(gain);
    gain.connect(ctx.destination);

    const freqs = { bell: 880, chime: 1047, pop: 440, default: 660 };
    const types = { bell: 'sine', chime: 'triangle', pop: 'square', default: 'sine' };

    osc.frequency.value = freqs[soundName] || 660;
    osc.type            = types[soundName] || 'sine';

    gain.gain.setValueAtTime(0.3, ctx.currentTime);
    gain.gain.exponentialRampToValueAtTime(0.001, ctx.currentTime + 0.8);

    osc.start();
    osc.stop(ctx.currentTime + 0.8);
  } catch (_) {
    // WebAudio non supporté — silencieux
  }
}

/* ════════════════════════════════════════════════════════════
   MODAL — suppression de données
════════════════════════════════════════════════════════════ */

function openDeleteModal() {
  const modal = document.getElementById('delete-modal');
  if (modal) modal.classList.add('open');
}

function closeDeleteModal() {
  const modal = document.getElementById('delete-modal');
  if (modal) modal.classList.remove('open');
}

function confirmDelete() {
  const pass = document.getElementById('del-pass')?.value;
  if (!pass) return;

  // Soumet un formulaire caché pour la suppression côté serveur
  const form = document.getElementById('delete-data-form');
  if (form) {
    document.getElementById('del-pass-hidden').value = pass;
    form.submit();
  }
}

/* ════════════════════════════════════════════════════════════
   RTL — direction du texte pour l'arabe
════════════════════════════════════════════════════════════ */

(function applyRTL() {
  const lang = document.documentElement.lang || 'fr';
  if (lang === 'ar') {
    document.body.classList.add('rtl');
  }
})();
