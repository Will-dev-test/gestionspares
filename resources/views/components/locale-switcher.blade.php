{{-- Sélecteur FR / EN : persiste le choix dans localStorage et traduit les éléments [data-i18n]. --}}
<div class="flex items-center gap-1 text-sm font-medium locale-switcher" role="group" aria-label="Language">
    <button
        type="button"
        data-locale-btn="fr"
        onclick="window.i18n.setLocale('fr')"
        class="px-2 py-1 rounded transition-colors"
        data-i18n="locale.fr"
    >FR</button>
    <span class="text-gray-400" aria-hidden="true">|</span>
    <button
        type="button"
        data-locale-btn="en"
        onclick="window.i18n.setLocale('en')"
        class="px-2 py-1 rounded transition-colors"
        data-i18n="locale.en"
    >EN</button>
</div>
