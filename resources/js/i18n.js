import fr from './locales/fr.json';
import en from './locales/en.json';

const STORAGE_KEY = 'locale';
const dictionaries = { fr, en };

let currentLocale = localStorage.getItem(STORAGE_KEY) ?? 'fr';

// Retourne la traduction d'une clé pour la locale active.
export function t(key) {
    return dictionaries[currentLocale]?.[key] ?? dictionaries.fr[key] ?? key;
}

export function getLocale() {
    return currentLocale;
}

// Met en évidence le bouton de langue actif (FR ou EN).
function updateLocaleButtons() {
    document.querySelectorAll('[data-locale-btn]').forEach((button) => {
        const isActive = button.getAttribute('data-locale-btn') === currentLocale;
        button.classList.toggle('!text-indigo-600', isActive);
        button.classList.toggle('font-semibold', isActive);
        button.classList.toggle('text-gray-500', !isActive);
        button.classList.toggle('hover:text-gray-800', !isActive);
        button.classList.toggle('opacity-100', isActive);
        button.classList.toggle('opacity-70', !isActive);
        button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });
}

// Applique les traductions aux éléments portant l'attribut data-i18n.
export function applyTranslations() {
    document.querySelectorAll('[data-i18n]').forEach((element) => {
        const key = element.getAttribute('data-i18n');
        if (key) {
            element.textContent = t(key);
        }
    });
    updateLocaleButtons();
}

// Change la locale, persiste le choix et met à jour les éléments [data-i18n].
export function setLocale(locale) {
    if (!dictionaries[locale]) {
        return;
    }

    currentLocale = locale;
    localStorage.setItem(STORAGE_KEY, locale);
    document.documentElement.lang = locale;
    applyTranslations();
}

document.addEventListener('DOMContentLoaded', () => {
    document.documentElement.lang = currentLocale;
    applyTranslations();
});

window.i18n = { t, setLocale, getLocale, applyTranslations };
