<?php

namespace Tests\Feature;

use App\Models\Demande;
use App\Models\Prestataire;
use App\Models\User;
use App\Notifications\DemandeStatutMisAJourNotification;
use App\Notifications\NouvelleDemandeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class DemandeTest extends TestCase
{
    use RefreshDatabase;

    private function client(): User
    {
        return User::factory()->create(['role' => 'CLIENT']);
    }

    private function prestataire(): Prestataire
    {
        $user = User::factory()->create(['role' => 'PRESTATAIRE']);

        return Prestataire::factory()->create(['user_id' => $user->id]);
    }

    public function test_prestataire_show_page_is_displayed(): void
    {
        $prestataire = $this->prestataire();

        $this->get(route('prestataires.show', $prestataire))
            ->assertOk()
            ->assertSee($prestataire->nom);
    }

    public function test_un_client_peut_envoyer_une_demande(): void
    {
        Notification::fake();

        $client = $this->client();
        $prestataire = $this->prestataire();

        $response = $this->actingAs($client)->post(route('demandes.store', $prestataire), [
            'message' => 'Bonjour, je suis intéressé(e).',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('demandes', [
            'client_id' => $client->id,
            'prestataire_id' => $prestataire->id,
            'statut' => 'EN_ATTENTE',
        ]);

        Notification::assertSentTo($prestataire->user, NouvelleDemandeNotification::class);
    }

    public function test_un_prestataire_ne_peut_pas_envoyer_de_demande(): void
    {
        $provUser = User::factory()->create(['role' => 'PRESTATAIRE']);
        Prestataire::factory()->create(['user_id' => $provUser->id]);

        $autrePrestataire = $this->prestataire();

        $this->actingAs($provUser)
            ->post(route('demandes.store', $autrePrestataire), ['message' => 'Salut'])
            ->assertForbidden();
    }

    public function test_on_ne_peut_pas_avoir_deux_demandes_en_attente_pour_le_meme_prestataire(): void
    {
        $client = $this->client();
        $prestataire = $this->prestataire();

        $this->actingAs($client)->post(route('demandes.store', $prestataire), ['message' => 'Un']);
        $this->actingAs($client)->post(route('demandes.store', $prestataire), ['message' => 'Deux']);

        $this->assertSame(1, Demande::where('client_id', $client->id)
            ->where('prestataire_id', $prestataire->id)
            ->count());
    }

    public function test_le_prestataire_proprietaire_peut_accepter_une_demande(): void
    {
        Notification::fake();

        $client = $this->client();
        $provUser = User::factory()->create(['role' => 'PRESTATAIRE']);
        $prestataire = Prestataire::factory()->create(['user_id' => $provUser->id]);

        $demande = Demande::create([
            'client_id' => $client->id,
            'prestataire_id' => $prestataire->id,
            'statut' => 'EN_ATTENTE',
        ]);

        $this->actingAs($provUser)
            ->patch(route('demandes.update', $demande), ['statut' => 'ACCEPTEE'])
            ->assertRedirect();

        $this->assertSame('ACCEPTEE', $demande->fresh()->statut);

        Notification::assertSentTo($client, DemandeStatutMisAJourNotification::class);
    }

    public function test_un_autre_prestataire_ne_peut_pas_repondre_a_une_demande(): void
    {
        $client = $this->client();
        $prestataire = $this->prestataire();
        $autreProvUser = User::factory()->create(['role' => 'PRESTATAIRE']);
        Prestataire::factory()->create(['user_id' => $autreProvUser->id]);

        $demande = Demande::create([
            'client_id' => $client->id,
            'prestataire_id' => $prestataire->id,
            'statut' => 'EN_ATTENTE',
        ]);

        $this->actingAs($autreProvUser)
            ->patch(route('demandes.update', $demande), ['statut' => 'ACCEPTEE'])
            ->assertForbidden();
    }

    public function test_le_dashboard_prestataire_affiche_les_demandes_recues(): void
    {
        $client = $this->client();
        $provUser = User::factory()->create(['role' => 'PRESTATAIRE']);
        $prestataire = Prestataire::factory()->create(['user_id' => $provUser->id]);

        Demande::create([
            'client_id' => $client->id,
            'prestataire_id' => $prestataire->id,
            'message' => 'Message de test unique',
            'statut' => 'EN_ATTENTE',
        ]);

        $this->actingAs($provUser)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee('Message de test unique');
    }

    public function test_le_dashboard_client_affiche_les_demandes_envoyees(): void
    {
        $client = $this->client();
        $prestataire = $this->prestataire();

        Demande::create([
            'client_id' => $client->id,
            'prestataire_id' => $prestataire->id,
            'statut' => 'EN_ATTENTE',
        ]);

        $this->actingAs($client)
            ->get(route('dashboard'))
            ->assertOk()
            ->assertSee($prestataire->nom);
    }
}
