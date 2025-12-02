<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class VehiculeFactory extends Factory
{
    public function definition(): array
    {
        return [
            'immatriculation' => strtoupper(fake()->bothify('??-###-??')),
            'marque'          => fake()->randomElement(['Peugeot','Renault','Citroën','BMW','Audi','Mercedes','Toyota','Volkswagen']),
            'modele'          => fake()->word(),
            'couleur'         => fake()->safeColorName(),
            'annee'           => fake()->year('now'),
            'kilometrage'     => fake()->numberBetween(0, 350000),
            'carrosserie'     => fake()->randomElement(['berline','SUV','break','coupé','monospace']),
            'energie'         => fake()->randomElement(['essence','diesel','électrique','hybride']),
            'boite'           => fake()->randomElement(['manuelle','automatique']),
        ];
    }
}