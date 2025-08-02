<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class PengumumanFactory extends Factory
{
    public function definition()
    {
        return [
            'judul' => $this->faker->sentence(6),
            'isi' => $this->faker->paragraphs(3, true),
            'tanggal' => $this->faker->dateTimeBetween('-1 month', 'now'),
            'penulis' => $this->faker->name,
        ];
    }
}