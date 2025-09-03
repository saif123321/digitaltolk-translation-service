<?php 
// database/factories/TranslationFactory.php
namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class TranslationFactory extends Factory
{
    public function definition(): array
    {
        $locales = ['en','fr','es','de','sv','it'];
        return [
            'key'     => fake()->unique()->slug(3),   // e.g. "user-login-title"
            'locale'  => fake()->randomElement($locales),
            'tag'     => fake()->randomElement(['web','mobile','desktop', null]),
            'content' => fake()->sentence(),
        ];
    }
}
