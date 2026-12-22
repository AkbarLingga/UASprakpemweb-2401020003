<?php

namespace Database\Factories;

use App\Models\Permintaan;
use App\Models\Ruang;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Permintaan>
 */
class PermintaanFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode' => fake()->unique()->bothify('RS9##'),
            'user_id' => User::factory(),
            'ruang_id' => Ruang::factory(),
            'catatan' => fake()->sentence(4),
            'status' => Permintaan::STATUS_MENUNGGU,
            'catatan_admin' => null,
        ];
    }
}
