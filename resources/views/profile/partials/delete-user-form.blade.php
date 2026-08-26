<div class="card border-0 shadow-sm mb-4">

    <div class="card-body p-4">

        <h5 class="fw-bold mb-1">Supprimer mon compte</h5>
        <p class="text-muted small mb-3">
            Une fois votre compte supprimé, toutes vos données seront définitivement effacées.
        </p>

        <button type="button" class="btn btn-outline-danger" data-bs-toggle="modal" data-bs-target="#confirmDeletionModal">
            Supprimer mon compte
        </button>

    </div>

</div>

<div class="modal fade" id="confirmDeletionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">

            <form method="POST" action="{{ route('profile.destroy') }}">
                @csrf
                @method('delete')

                <div class="modal-header">
                    <h5 class="modal-title">Êtes-vous sûr(e) de vouloir supprimer votre compte ?</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Fermer"></button>
                </div>

                <div class="modal-body">
                    <p class="small text-muted">
                        Cette action est définitive. Merci de saisir votre mot de passe pour confirmer.
                    </p>

                    <x-input-label for="delete_password" value="Mot de passe" />
                    <x-text-input id="delete_password" name="password" type="password" class="w-100" placeholder="Mot de passe" />
                    <x-input-error :messages="$errors->userDeletion->get('password')" class="mt-1" />
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Annuler</button>
                    <button type="submit" class="btn btn-danger">Supprimer définitivement</button>
                </div>

            </form>

        </div>
    </div>
</div>

@if($errors->userDeletion->isNotEmpty())
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            new bootstrap.Modal(document.getElementById('confirmDeletionModal')).show();
        });
    </script>
@endif
