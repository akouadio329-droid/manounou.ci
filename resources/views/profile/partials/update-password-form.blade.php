<div class="card border-0 shadow-sm mb-4">

    <div class="card-body p-4">

        <h5 class="fw-bold mb-1">Mot de passe</h5>
        <p class="text-muted small mb-3">Utilisez un mot de passe long et unique pour rester en sécurité.</p>

        <form method="POST" action="{{ route('password.update') }}">
            @csrf
            @method('put')

            <div class="mb-3">
                <x-input-label for="update_password_current_password" value="Mot de passe actuel" />
                <x-text-input id="update_password_current_password" name="current_password" type="password" class="w-100" autocomplete="current-password" />
                <x-input-error :messages="$errors->updatePassword->get('current_password')" class="mt-1" />
            </div>

            <div class="mb-3">
                <x-input-label for="update_password_password" value="Nouveau mot de passe" />
                <x-text-input id="update_password_password" name="password" type="password" class="w-100" autocomplete="new-password" />
                <p class="form-text small text-muted mb-0">Au moins 8 caractères, avec des lettres et des chiffres.</p>
                <x-input-error :messages="$errors->updatePassword->get('password')" class="mt-1" />
            </div>

            <div class="mb-3">
                <x-input-label for="update_password_password_confirmation" value="Confirmer le mot de passe" />
                <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" class="w-100" autocomplete="new-password" />
                <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" class="mt-1" />
            </div>

            <button type="submit" class="btn btn-brand">Enregistrer</button>

            @if (session('status') === 'password-updated')
                <span class="text-success small ms-2">Enregistré.</span>
            @endif

        </form>

    </div>

</div>
