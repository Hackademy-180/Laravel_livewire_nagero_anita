<?php

namespace Database\Factories;

use App\Models\Post;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Post>
 */
class PostFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            //Logica Impost Factories; laravel usa i factory per i dati fittizzi

            'title'=>fake()->sentences(3),
            'content'=>fake()->sentences(120)
        ];
    }
}
