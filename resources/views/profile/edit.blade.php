<x-app-layout>

    <x-slot name="header">
        <h2 class="fw-bold mb-0" style="color: var(--brand-pink);">
            Mon profil
        </h2>
    </x-slot>

    @if (session('status') && session('status') !== 'profile-updated' && session('status') !== 'password-updated')
        <div class="alert alert-success">{{ session('status') }}</div>
    @endif

    <div class="row justify-content-center">
        <div class="col-lg-8">

            @include('profile.partials.update-profile-information-form')

            @if($user->estPrestataire() && $user->prestataire)
                @include('profile.partials.update-prestataire-profile-form')
            @endif

            @include('profile.partials.update-password-form')

            @include('profile.partials.delete-user-form')

        </div>
    </div>

</x-app-layout>
