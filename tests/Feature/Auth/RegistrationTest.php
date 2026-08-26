<?php

namespace Tests\Feature\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $response = $this->get('/register');

        $response->assertStatus(200);
    }

    public function test_new_client_can_register(): void
    {
        $response = $this->post('/inscription/famille', [
            'name' => 'Test Client',
            'email' => 'client@example.com',
            'password' => 'password1',
            'password_confirmation' => 'password1',
            'telephone' => '0700000000',
            'ville' => 'Abidjan',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard', absolute: false));

        $this->assertDatabaseHas('users', [
            'email' => 'client@example.com',
            'role' => 'CLIENT',
        ]);
    }

    public function test_email_must_be_unique_to_register(): void
    {
        User::factory()->create(['email' => 'duplicate@example.com']);

        $response = $this->post('/inscription/famille', [
            'name' => 'Second',
            'email' => 'duplicate@example.com',
            'password' => 'password1',
            'password_confirmation' => 'password1',
            'telephone' => '0711111111',
            'ville' => 'Bouaké',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertSame(1, User::where('email', 'duplicate@example.com')->count());
    }

    public function test_password_without_a_number_is_rejected(): void
    {
        $response = $this->post('/inscription/famille', [
            'name' => 'Test Client',
            'email' => 'client2@example.com',
            'password' => 'passwordonly',
            'password_confirmation' => 'passwordonly',
            'telephone' => '0700000000',
            'ville' => 'Abidjan',
        ]);

        $response->assertSessionHasErrors('password');
        $this->assertGuest();
    }

    public function test_un_client_deja_connecte_ne_voit_pas_le_formulaire_prestataire(): void
    {
        $client = User::factory()->create(['role' => 'CLIENT']);

        $this->actingAs($client)
            ->get('/inscription/nounou')
            ->assertOk()
            ->assertSee('Vous êtes déjà connecté')
            ->assertDontSee('name="cv"', false);
    }

    public function test_la_ville_doit_faire_partie_de_la_liste(): void
    {
        $response = $this->post('/inscription/famille', [
            'name' => 'Test Client',
            'email' => 'ville-invalide@example.com',
            'password' => 'password1',
            'password_confirmation' => 'password1',
            'telephone' => '0700000000',
            'ville' => 'Paris',
        ]);

        $response->assertSessionHasErrors('ville');
        $this->assertGuest();
    }

    public function test_un_client_deja_connecte_ne_peut_pas_creer_un_second_compte_par_le_formulaire(): void
    {
        $client = User::factory()->create(['role' => 'CLIENT']);

        $this->actingAs($client)->post('/inscription/famille', [
            'name' => 'Intrus',
            'email' => 'intrus@example.com',
            'password' => 'password1',
            'password_confirmation' => 'password1',
            'telephone' => '0700000000',
            'ville' => 'Abidjan',
        ]);

        $this->assertDatabaseMissing('users', ['email' => 'intrus@example.com']);
    }
}
