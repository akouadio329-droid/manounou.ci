<?php

namespace Database\Factories;

use App\Models\Prestataire;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Prestataire>
 */
class PrestataireFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    private const VILLES = [
        'Abidjan',
        'Yamoussoukro',
        'Bouaké',
        'San-Pédro',
        'Korhogo',
        'Daloa',
    ];

    private const QUARTIERS = [
        'Cocody',
        'Yopougon',
        'Marcory',
        'Treichville',
        'Adjamé',
        'Koumassi',
        'Angré',
        null,
    ];

    public function definition(): array
    {
        $typeService = $this->faker->randomElement(['NOUNOU', 'SERVANTE']);
        $tarifPeriode = $this->faker->randomElement(['JOURNALIER', 'MENSUEL']);

        return [
            'nom' => $this->faker->lastName(),
            'prenoms' => $this->faker->firstName('female'),
            'telephone' => '07' . $this->faker->numerify('########'),

            'type_service' => $typeService,

            'ville' => $this->faker->randomElement(self::VILLES),
            'quartier' => $this->faker->randomElement(self::QUARTIERS),

            'experience_annees' => $this->faker->numberBetween(0, 20),
            'tarif_periode' => $tarifPeriode,
            'tarif_montant' => $tarifPeriode === 'MENSUEL'
                ? $this->faker->numberBetween(50000, 200000)
                : $this->faker->numberBetween(2500, 10000),

            'description' => $typeService === 'NOUNOU'
                ? "Garde d'enfants, aide aux devoirs, expérience en petite enfance."
                : 'Ménage, repassage, cuisine, entretien général du logement.',

            'disponible' => $this->faker->boolean(80),
        ];
    }
}
