<x-guest-layout>

    <h4 class="mb-2 fw-bold text-center">Créer un compte</h4>

    <p class="text-muted text-center small mb-4">
        Dites-nous qui vous êtes pour vous proposer le bon formulaire.
    </p>

    <div class="d-grid gap-3">

        <a href="{{ route('register.prestataire') }}" class="btn btn-brand btn-lg py-3">
            <i class="bi bi-person-badge-fill me-2"></i>
            Je suis une nounou / servante
            <div class="small fw-normal mt-1" style="opacity:.85;">
                Je cherche un emploi et je crée mon profil avec mon CV
            </div>
        </a>

        <a href="{{ route('register.client') }}" class="btn btn-outline-brand btn-lg py-3">
            <i class="bi bi-house-heart me-2"></i>
            Je cherche une aide à domicile
            <div class="small fw-normal mt-1" style="opacity:.85;">
                Je crée un compte pour consulter les profils disponibles
            </div>
        </a>

    </div>

    <hr class="my-4">

    <p class="text-center small mb-0">
        Déjà inscrit(e) ?
        <a href="{{ route('login') }}" class="text-decoration-none fw-bold">Se connecter</a>
    </p>

</x-guest-layout>
