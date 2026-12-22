<?php

namespace Database\Seeders;

use App\Models\Ruang;
use Illuminate\Database\Seeder;

class RuangSeeder extends Seeder
{
    /**
     * Data awal ruang Paket A.
     */
    public function run(): void
    {
        Ruang::updateOrCreate(['kode' => 'RG01'], ['nama' => 'Lab Komputer']);
        Ruang::updateOrCreate(['kode' => 'RG02'], ['nama' => 'Ruang Seminar']);
    }
}
