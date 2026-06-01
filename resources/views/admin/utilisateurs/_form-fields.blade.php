@php
    $isEdit = $editMode ?? false;
    $firstname = old('firstname', $utilisateur->firstname ?? '');
    $lastname = old('lastname', $utilisateur->lastname ?? '');
    $email = old('email', $utilisateur->email ?? '');
    $role = old('role', $utilisateur->role?->value ?? '');
    $isActive = old('is_active', $utilisateur->is_active ?? true);
@endphp
<div>
    <x-input-label :for="'firstname_'.$prefix" data-i18n="auth.first_name">Prénom</x-input-label>
    <x-text-input :id="'firstname_'.$prefix" name="firstname" class="mt-1 block w-full rounded-xl" :value="$firstname" required />
    <x-input-error :messages="$errors->get('firstname')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label :for="'lastname_'.$prefix" data-i18n="auth.last_name">Nom</x-input-label>
    <x-text-input :id="'lastname_'.$prefix" name="lastname" class="mt-1 block w-full rounded-xl" :value="$lastname" required />
    <x-input-error :messages="$errors->get('lastname')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label :for="'email_'.$prefix" data-i18n="auth.email">E-mail</x-input-label>
    <x-text-input :id="'email_'.$prefix" name="email" type="email" class="mt-1 block w-full rounded-xl" :value="$email" required />
    <x-input-error :messages="$errors->get('email')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label :for="'role_'.$prefix" data-i18n="users.role">Rôle</x-input-label>
    <select id="role_{{ $prefix }}" name="role" class="mt-1 block w-full rounded-xl border-gray-300 shadow-sm" required>
        @foreach ($roles as $r)
            <option value="{{ $r->value }}" @selected($role === $r->value) data-i18n="{{ $r->translationKey() }}"></option>
        @endforeach
    </select>
    <x-input-error :messages="$errors->get('role')" class="mt-2" />
</div>
<div class="mt-4">
    <label class="inline-flex items-center">
        <input type="hidden" name="is_active" value="0">
        <input type="checkbox" name="is_active" value="1" class="rounded border-gray-300" @checked($isActive)>
        <span class="ms-2 text-sm text-gray-700">Compte actif</span>
    </label>
</div>
<div class="mt-4">
    <x-input-label :for="'password_'.$prefix">
        <span data-i18n="{{ $isEdit ? 'users.password_optional_edit' : 'users.password_optional_create' }}">
            {{ $isEdit ? 'Nouveau mot de passe (optionnel)' : 'Mot de passe (optionnel, défaut : password)' }}
        </span>
    </x-input-label>
    <x-text-input :id="'password_'.$prefix" name="password" type="password" class="mt-1 block w-full rounded-xl"
        autocomplete="new-password" />
    <x-input-error :messages="$errors->get('password')" class="mt-2" />
</div>
<div class="mt-4">
    <x-input-label :for="'password_confirmation_'.$prefix" data-i18n="auth.password_confirm">Confirmer le mot de passe</x-input-label>
    <x-text-input :id="'password_confirmation_'.$prefix" name="password_confirmation" type="password"
        class="mt-1 block w-full rounded-xl" autocomplete="new-password" />
    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
</div>
