<?php

namespace Tests\Feature;

use App\Models\Avis;
use App\Models\Demande;
use App\Models\Prestataire;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AvisTest extends TestCase
{
    use RefreshDatabase;

    private function clientAvecDemandeAcceptee(Prestataire $prestataire): User
    {
        $client = User::factory()->create(['role' => 'CLIENT']);

        Demande::create([
            'client_id' => $client->id,
            'prestataire_id' => $prestataire->id,
            'statut' => 'ACCEPTEE',
        ]);

        return $client;
    }

    private function prestataire(): Prestataire
    {
        $user = User::factory()->create(['role' => 'PRESTATAIRE']);

        return Prestataire::factory()->create(['user_id' => $user->id]);
    }

    public function test_un_client_avec_une_demande_acceptee_peut_noter(): void
    {
        $prestataire = $this->prestataire();
        $client = $this->clientAvecDemandeAcceptee($prestataire);

        $response = $this->actingAs($client)->post(route('avis.store', $prestataire), [
            'note' => 5,
            'commentaire' => 'Excellente nounou, très ponctuelle.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('avis', [
            'client_id' => $client->id,
            'prestataire_id' => $prestataire->id,
            'note' => 5,
        ]);
    }

    public function test_un_client_sans_demande_acceptee_ne_peut_pas_noter(): void
    {
        $prestataire = $this->prestataire();
        $client = User::factory()->create(['role' => 'CLIENT']);

        $this->actingAs($client)
            ->post(route('avis.store', $prestataire), ['note' => 4])
            ->assertForbidden();

        $this->assertDatabaseMissing('avis', ['client_id' => $client->id]);
    }

    public function test_un_prestataire_ne_peut_pas_noter(): void
    {
        $prestataire = $this->prestataire();
        $autreProvUser = User::factory()->create(['role' => 'PRESTATAIRE']);

        $this->actingAs($autreProvUser)
            ->post(route('avis.store', $prestataire), ['note' => 4])
            ->assertForbidden();
    }

    public function test_la_note_doit_etre_entre_1_et_5(): void
    {
        $prestataire = $this->prestataire();
        $client = $this->clientAvecDemandeAcceptee($prestataire);

        $this->actingAs($client)
            ->post(route('avis.store', $prestataire), ['note' => 7])
            ->assertSessionHasErrors('note');
    }

    public function test_renvoyer_un_avis_met_a_jour_celui_existant_au_lieu_den_creer_un_second(): void
    {
        $prestataire = $this->prestataire();
        $client = $this->clientAvecDemandeAcceptee($prestataire);

        $this->actingAs($client)->post(route('avis.store', $prestataire), ['note' => 3]);
        $this->actingAs($client)->post(route('avis.store', $prestataire), ['note' => 5, 'commentaire' => 'Finalement parfait']);

        $this->assertSame(1, Avis::where('client_id', $client->id)->count());
        $this->assertSame(5, Avis::where('client_id', $client->id)->first()->note);
    }

    public function test_la_note_moyenne_est_affichee_sur_la_fiche_profil(): void
    {
        $prestataire = $this->prestataire();
        $clientA = $this->clientAvecDemandeAcceptee($prestataire);
        $clientB = $this->clientAvecDemandeAcceptee($prestataire);

        Avis::create(['client_id' => $clientA->id, 'prestataire_id' => $prestataire->id, 'note' => 4]);
        Avis::create(['client_id' => $clientB->id, 'prestataire_id' => $prestataire->id, 'note' => 2]);

        $this->get(route('prestataires.show', $prestataire))
            ->assertOk()
            ->assertSee('3.0');
    }
}
