<?php

namespace Tests\Feature;

use App\Models\Prestataire;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DisponibiliteTest extends TestCase
{
    use RefreshDatabase;

    public function test_un_prestataire_peut_masquer_puis_reafficher_son_profil(): void
    {
        $user = User::factory()->create(['role' => 'PRESTATAIRE']);
        $prestataire = Prestataire::factory()->create(['user_id' => $user->id, 'disponible' => true]);

        $this->actingAs($user)
            ->patch(route('disponibilite.update'))
            ->assertRedirect();

        $this->assertFalse($prestataire->fresh()->disponible);

        $this->actingAs($user)
            ->patch(route('disponibilite.update'))
            ->assertRedirect();

        $this->assertTrue($prestataire->fresh()->disponible);
    }

    public function test_un_profil_masque_disparait_de_la_recherche_publique(): void
    {
        $user = User::factory()->create(['role' => 'PRESTATAIRE']);
        $prestataire = Prestataire::factory()->create(['user_id' => $user->id, 'disponible' => true]);

        $this->actingAs($user)->patch(route('disponibilite.update'));

        $this->get(route('prestataires.index'))
            ->assertOk()
            ->assertDontSee($prestataire->nom);
    }

    public function test_un_client_ne_peut_pas_changer_la_disponibilite(): void
    {
        $client = User::factory()->create(['role' => 'CLIENT']);

        $this->actingAs($client)
            ->patch(route('disponibilite.update'))
            ->assertForbidden();
    }
}
