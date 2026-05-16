<?php

namespace Database\Seeders;

use App\Models\ArsipBerkas;
use App\Models\BukuTamu;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'is_active' => true,
        ]);

        // Create petugas users
        User::create([
            'name' => 'Petugas Satu',
            'email' => 'petugas@example.com',
            'password' => Hash::make('password123'),
            'role' => 'petugas',
            'is_active' => true,
        ]);

        User::factory(2)->petugas()->create();

        // Create bupati user
        User::create([
            'name' => 'Bupati Sambutan',
            'email' => 'bupati@example.com',
            'password' => Hash::make('password123'),
            'role' => 'bupati',
            'is_active' => true,
        ]);

        // Create 20 sample guests
        BukuTamu::factory(20)->create();

        // Create status history for each guest
        BukuTamu::all()->each(function ($bukuTamu) {
            // Initial status when created
            $bukuTamu->statusHistories()->create([
                'user_id' => User::where('role', 'petugas')->first()->id,
                'status' => 'menunggu',
                'keterangan' => 'Data tamu baru ditambahkan ke sistem.',
            ]);

            // Random additional status updates
            if (random_int(0, 1)) {
                $bukuTamu->statusHistories()->create([
                    'user_id' => User::where('role', 'petugas')->first()->id,
                    'status' => 'diproses',
                    'keterangan' => 'Data tamu sedang diproses oleh petugas.',
                ]);
            }

            if (random_int(0, 1)) {
                $statusArray = ['diterima', 'disposisi', 'selesai', 'ditolak'];
                $finalStatus = $statusArray[array_rand($statusArray)];
                $bukuTamu->statusHistories()->create([
                    'user_id' => User::where('role', 'bupati')->first()->id,
                    'status' => $finalStatus,
                    'keterangan' => 'Tamu telah ditindaklanjuti oleh Bupati.',
                ]);
            }

            // Update main status to latest
            $latestHistory = $bukuTamu->statusHistories()->latest()->first();
            $bukuTamu->update(['status' => $latestHistory->status]);
        });

        // Create sample documents
        ArsipBerkas::factory(10)->create();
    }
}
