<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PrestataireRegistrationTest extends TestCase
{
    use RefreshDatabase;

    private function validPayload(array $overrides = []): array
    {
        return array_merge([
            'nom' => 'Kouassi',
            'prenoms' => 'Aya',
            'email' => 'aya.kouassi@example.com',
            'password' => 'password1',
            'password_confirmation' => 'password1',
            'telephone' => '0700000000',
            'type_service' => 'NOUNOU',
            'ville' => 'Abidjan',
            'quartier' => 'Cocody',
            'experience_annees' => 3,
            'tarif_periode' => 'JOURNALIER',
            'tarif_montant' => 5000,
            'description' => 'Garde d\'enfants expérimentée.',
            'cv' => UploadedFile::fake()->create('cv.pdf', 200, 'application/pdf'),
            'photo' => UploadedFile::fake()->image('photo.jpg'),
        ], $overrides);
    }

    public function test_un_prestataire_peut_sinscrire_avec_cv_et_photo(): void
    {
        Storage::fake('public');

        $response = $this->post('/inscription/nounou', $this->validPayload());

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('users', [
            'email' => 'aya.kouassi@example.com',
            'role' => 'PRESTATAIRE',
        ]);

        $prestataire = \App\Models\Prestataire::first();

        $this->assertNotNull($prestataire->cv_path);
        $this->assertNotNull($prestataire->photo_path);

        Storage::disk('public')->assertExists($prestataire->cv_path);
        Storage::disk('public')->assertExists($prestataire->photo_path);
    }

    public function test_un_prestataire_peut_choisir_un_tarif_mensuel(): void
    {
        Storage::fake('public');

        $this->post('/inscription/nounou', $this->validPayload([
            'email' => 'mensuel@example.com',
            'tarif_periode' => 'MENSUEL',
            'tarif_montant' => 100000,
        ]));

        $this->assertDatabaseHas('prestataires', [
            'tarif_periode' => 'MENSUEL',
            'tarif_montant' => 100000,
        ]);
    }

    public function test_la_periode_de_tarif_est_obligatoire_et_limitee(): void
    {
        Storage::fake('public');

        $response = $this->post('/inscription/nounou', $this->validPayload([
            'tarif_periode' => 'ANNUEL',
        ]));

        $response->assertSessionHasErrors('tarif_periode');
        $this->assertGuest();
    }

    public function test_la_photo_est_obligatoire(): void
    {
        Storage::fake('public');

        $payload = $this->validPayload();
        unset($payload['photo']);

        $response = $this->post('/inscription/nounou', $payload);

        $response->assertSessionHasErrors('photo');
        $this->assertGuest();
    }

    public function test_la_photo_doit_etre_une_image(): void
    {
        Storage::fake('public');

        $payload = $this->validPayload([
            'photo' => UploadedFile::fake()->create('notes.txt', 10, 'text/plain'),
        ]);

        $response = $this->post('/inscription/nounou', $payload);

        $response->assertSessionHasErrors('photo');
        $this->assertGuest();
    }
}
