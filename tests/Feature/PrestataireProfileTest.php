<?php

namespace Tests\Feature;

use App\Models\Prestataire;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrestataireProfileTest extends TestCase
{
    use RefreshDatabase;

    private function prestataireUser(): User
    {
        $user = User::factory()->create(['role' => 'PRESTATAIRE']);
        Prestataire::factory()->create(['user_id' => $user->id, 'nom' => 'Ancien', 'prenoms' => 'Nom']);

        return $user->fresh();
    }

    public function test_le_profil_saffiche_avec_la_section_prestataire(): void
    {
        $user = $this->prestataireUser();

        $this->actingAs($user)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertSee('Mon profil professionnel');
    }

    public function test_un_client_ne_voit_pas_la_section_prestataire(): void
    {
        $client = User::factory()->create(['role' => 'CLIENT']);

        $this->actingAs($client)
            ->get(route('profile.edit'))
            ->assertOk()
            ->assertDontSee('Mon profil professionnel');
    }

    public function test_un_prestataire_peut_modifier_son_profil(): void
    {
        $user = $this->prestataireUser();

        $response = $this->actingAs($user)->patch(route('prestataire.profile.update'), [
            'nom' => 'Kouassi',
            'prenoms' => 'Aya',
            'telephone' => '0711111111',
            'type_service' => 'SERVANTE',
            'ville' => 'Bouaké',
            'quartier' => 'Nimbo',
            'experience_annees' => 7,
            'tarif_periode' => 'MENSUEL',
            'tarif_montant' => 120000,
            'description' => 'Nouvelle description.',
        ]);

        $response->assertRedirect();

        $this->assertDatabaseHas('prestataires', [
            'user_id' => $user->id,
            'nom' => 'Kouassi',
            'prenoms' => 'Aya',
            'type_service' => 'SERVANTE',
            'tarif_periode' => 'MENSUEL',
            'tarif_montant' => 120000,
        ]);

        $this->assertSame('Aya Kouassi', $user->fresh()->name);
        $this->assertSame('Bouaké', $user->fresh()->ville);
    }

    public function test_un_prestataire_peut_remplacer_son_cv_et_sa_photo(): void
    {
        Storage::fake('public');

        $user = $this->prestataireUser();
        $prestataire = $user->prestataire;

        $response = $this->actingAs($user)->patch(route('prestataire.profile.update'), [
            'nom' => $prestataire->nom,
            'prenoms' => $prestataire->prenoms,
            'telephone' => $prestataire->telephone,
            'type_service' => $prestataire->type_service,
            'ville' => $prestataire->ville,
            'experience_annees' => $prestataire->experience_annees,
            'tarif_periode' => $prestataire->tarif_periode,
            'tarif_montant' => $prestataire->tarif_montant,
            'cv' => UploadedFile::fake()->create('nouveau-cv.pdf', 100, 'application/pdf'),
            'photo' => UploadedFile::fake()->image('nouvelle-photo.jpg'),
        ]);

        $response->assertRedirect();

        $prestataire->refresh();

        $this->assertNotNull($prestataire->cv_path);
        $this->assertNotNull($prestataire->photo_path);
        Storage::disk('public')->assertExists($prestataire->cv_path);
        Storage::disk('public')->assertExists($prestataire->photo_path);
    }

    public function test_un_client_ne_peut_pas_modifier_un_profil_prestataire(): void
    {
        $client = User::factory()->create(['role' => 'CLIENT']);

        $this->actingAs($client)
            ->patch(route('prestataire.profile.update'), ['nom' => 'X'])
            ->assertForbidden();
    }
}
