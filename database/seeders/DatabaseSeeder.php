<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Admin default PPDB
        $adminEmail = collect(explode(',', config('ppdb.admin_emails')))->first() ?? 'admin@smasantopaulus.sch.id';
        User::create([
            'name' => 'Admin PPDB',
            'email' => trim($adminEmail),
            'password' => bcrypt('ppdb123'),
        ]);

        // Kelas contoh
        \App\Models\Kelas::insert([
            ['nama_kelas' => 'X IPA 1', 'tingkat' => 'X', 'jurusan' => 'IPA', 'kapasitas' => 36, 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'X IPA 2', 'tingkat' => 'X', 'jurusan' => 'IPA', 'kapasitas' => 36, 'created_at' => now(), 'updated_at' => now()],
            ['nama_kelas' => 'X IPS 1', 'tingkat' => 'X', 'jurusan' => 'IPS', 'kapasitas' => 36, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
