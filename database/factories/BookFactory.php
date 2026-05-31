<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Book>
 */
class BookFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "designation" => $this->faker->unique()->sentence(3),
            "description" => $this->faker->paragraph(),
            "type" => $this->faker->randomElement([
                "Texte",
                "Audible",
                "E-Book",
            ]),
            "langue" => $this->faker->randomElement([
                "Arabe",
                "Francais",
                "Anglais",
                "Espagnol",
                "Allemand",
            ]),
            "editeur" => $this->faker->company(),
            "prix" => $this->faker->randomFloat(2, 0, 900),
            "auteur" => $this->faker->name(),
            "cover" => $this->faker->randomElement(
                array_map(fn($i) => "$i.jpg", range(1, 52))
            ),
            "category_id" => $this->faker->randomElement([1, 2, 3, 4, 5, 6]),
        ];
    }
}
