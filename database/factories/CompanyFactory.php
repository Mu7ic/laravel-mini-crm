<?php

namespace Database\Factories;

use App\Models\Company;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Company>
 */
class CompanyFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'name' => fake()->unique()->company(),
            'inn' => self::legalInn(),
            'industry' => fake()->randomElement(['Розничная торговля', 'Логистика', 'Производство', 'IT', 'Образование']),
            'website' => fake()->url(),
            'phone' => fake()->numerify('+7 9## ###-##-##'),
            'email' => fake()->companyEmail(),
            'city' => fake()->city(),
        ];
    }

    /**
     * A random ten-digit INN of an organization with a correct check digit.
     */
    public static function legalInn(): string
    {
        $digits = array_map(fn (): int => random_int(0, 9), range(1, 9));
        $digits[0] = random_int(1, 9);
        $weights = [2, 4, 10, 3, 5, 9, 4, 6, 8];
        $sum = 0;

        foreach ($weights as $index => $weight) {
            $sum += $digits[$index] * $weight;
        }

        return implode('', $digits).($sum % 11 % 10);
    }
}
