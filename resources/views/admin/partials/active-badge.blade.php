@if ($active)
    <span class="inline-flex items-center gap-1.5 text-green-700">
        <span class="w-2 h-2 rounded-full bg-green-500"></span>
        <span data-i18n="users.active">Actif</span>
    </span>
@else
    <span class="inline-flex items-center gap-1.5 text-gray-500">
        <span class="w-2 h-2 rounded-full bg-gray-400"></span>
        <span data-i18n="users.inactive">Inactif</span>
    </span>
@endif
