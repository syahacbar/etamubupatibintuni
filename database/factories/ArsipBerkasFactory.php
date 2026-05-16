<?php

namespace Database\Factories;

use App\Models\ArsipBerkas;
use App\Models\BukuTamu;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\ArsipBerkas>
 */
class ArsipBerkasFactory extends Factory
{
    protected $model = ArsipBerkas::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'buku_tamu_id' => BukuTamu::inRandomOrder()->first()->id ?? BukuTamu::factory(),
            'nama_berkas' => fake()->word() . '.' . fake()->randomElement(['pdf', 'doc', 'docx', 'jpg', 'png']),
            'file_path' => 'berkas/dummy-' . fake()->uuid() . '.pdf',
            'file_type' => fake()->randomElement(['pdf', 'doc', 'docx', 'jpg', 'png']),
            'file_size' => fake()->numberBetween(1024, 5242880),
            'uploaded_by' => User::first()->id ?? User::factory()->petugas(),
        ];
    }
}
