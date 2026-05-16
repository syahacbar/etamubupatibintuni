<?php

namespace Database\Factories;

use App\Models\BukuTamu;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\BukuTamu>
 */
class BukuTamuFactory extends Factory
{
    protected $model = BukuTamu::class;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'user_id' => User::where('role', 'petugas')->first()->id ?? User::factory()->petugas(),
            'nama_lengkap' => fake()->name(),
            'nik' => fake()->unique()->numberBetween(10000000000000000, 99999999999999999),
            'instansi' => fake()->company(),
            'jabatan' => fake()->jobTitle(),
            'no_hp' => fake()->phoneNumber(),
            'email' => fake()->unique()->safeEmail(),
            'alamat' => fake()->address(),
            'tujuan_kunjungan' => fake()->sentence(),
            'bertemu_dengan' => fake()->name(),
            'keperluan' => fake()->paragraph(),
            'prioritas' => fake()->randomElement(['biasa', 'penting', 'sangat penting']),
            'tanggal_kunjungan' => fake()->dateTimeBetween('-30 days', '+30 days')->format('Y-m-d'),
            'jam_kunjungan' => fake()->time('H:i'),
            'status' => fake()->randomElement(['menunggu', 'diproses', 'diterima', 'disposisi', 'selesai', 'ditolak']),
            'catatan' => fake()->optional()->paragraph(),
            'foto' => null,
        ];
    }
}
