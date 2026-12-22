<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Tiga akun uji; kata sandi disimpan sebagai hash lewat cast "hashed" pada model User.
     */
    public function run(): void
    {
        $akun = [
            ['name' => 'admin', 'email' => 'admin@uas.test', 'role' => 'admin'],
            ['name' => 'pemohon_1', 'email' => 'pemohon_1@uas.test', 'role' => 'pemohon'],
            ['name' => 'pemohon_2', 'email' => 'pemohon_2@uas.test', 'role' => 'pemohon'],
        ];

        foreach ($akun as $data) {
            User::updateOrCreate(
                ['email' => $data['email']],
                ['name' => $data['name'], 'role' => $data['role'], 'password' => 'password'],
            );
        }
    }
}
