<?php

namespace Database\Seeders;

use App\Models\Permintaan;
use App\Models\Ruang;
use App\Models\User;
use Illuminate\Database\Seeder;

class PermintaanSeeder extends Seeder
{
    /**
     * Dua permintaan awal berstatus menunggu.
     */
    public function run(): void
    {
        $data = [
            ['kode' => 'RS01', 'email' => 'pemohon_1@uas.test', 'ruang' => 'RG01', 'catatan' => 'Praktikum tambahan'],
            ['kode' => 'RS02', 'email' => 'pemohon_2@uas.test', 'ruang' => 'RG02', 'catatan' => 'Seminar proposal'],
        ];

        foreach ($data as $baris) {
            Permintaan::updateOrCreate(['kode' => $baris['kode']], [
                'user_id' => User::where('email', $baris['email'])->value('id'),
                'ruang_id' => Ruang::where('kode', $baris['ruang'])->value('id'),
                'catatan' => $baris['catatan'],
                'status' => Permintaan::STATUS_MENUNGGU,
                'catatan_admin' => null,
            ]);
        }
    }
}
