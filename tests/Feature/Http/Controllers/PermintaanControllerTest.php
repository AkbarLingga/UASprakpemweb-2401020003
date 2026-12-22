<?php

namespace Tests\Feature\Http\Controllers;

use App\Models\Permintaan;
use App\Models\Ruang;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

/**
 * Enam skenario uji wajib Paket A, dijalankan di atas data seeder (RG01, RG02, RS01, RS02).
 */
class PermintaanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected bool $seed = true;

    // ===== Skenario 1: alur normal =====

    public function test_pemohon_1_membuat_permintaan_rg02_tersimpan_menunggu_dengan_user_id_akun_login(): void
    {
        $pemohon1 = $this->akun('pemohon_1');
        $pemohon2 = $this->akun('pemohon_2');
        $ruangSeminar = Ruang::where('kode', 'RG02')->firstOrFail();

        $response = $this->actingAs($pemohon1)->post(route('permintaan.store'), [
            'ruang_id' => $ruangSeminar->id,
            'catatan' => 'Rapat kelompok riset',
            'user_id' => $pemohon2->id,
            'status' => 'disetujui',
        ]);

        $response->assertRedirect(route('permintaan.index'));
        $this->assertDatabaseHas('permintaans', [
            'kode' => 'RS03',
            'user_id' => $pemohon1->id,
            'ruang_id' => $ruangSeminar->id,
            'catatan' => 'Rapat kelompok riset',
            'status' => 'menunggu',
        ]);

        $this->actingAs($pemohon1)->get(route('permintaan.index'))
            ->assertOk()
            ->assertSeeInOrder(['RS01', 'RG01 - Lab Komputer', 'menunggu', 'RS03', 'RG02 - Ruang Seminar', 'menunggu'])
            ->assertDontSee('RS02');
    }

    public function test_admin_melihat_permintaan_milik_kedua_pemohon(): void
    {
        $this->actingAs($this->akun('admin'))->get(route('permintaan.index'))
            ->assertOk()
            ->assertSeeInOrder(['RS01', 'pemohon_1', 'RG01 - Lab Komputer', 'RS02', 'pemohon_2', 'RG02 - Ruang Seminar'])
            ->assertDontSee('Buat permintaan');
    }

    // ===== Skenario 2: keputusan admin =====

    public function test_admin_menyetujui_rs01_dan_menolak_rs02_dengan_catatan(): void
    {
        $admin = $this->akun('admin');

        $this->actingAs($admin)->patch(route('permintaan.putuskan', 'RS01'), [
            'status' => 'disetujui',
            'catatan_admin' => 'Silakan gunakan sesuai jadwal.',
        ])->assertRedirect(route('permintaan.show', 'RS01'));

        $this->actingAs($admin)->patch(route('permintaan.putuskan', 'RS02'), [
            'status' => 'ditolak',
            'catatan_admin' => 'Ruang dipakai ujian.',
        ])->assertRedirect(route('permintaan.show', 'RS02'));

        $this->assertDatabaseHas('permintaans', ['kode' => 'RS01', 'status' => 'disetujui', 'catatan_admin' => 'Silakan gunakan sesuai jadwal.']);
        $this->assertDatabaseHas('permintaans', ['kode' => 'RS02', 'status' => 'ditolak', 'catatan_admin' => 'Ruang dipakai ujian.']);

        $this->actingAs($this->akun('pemohon_1'))->get(route('permintaan.show', 'RS01'))
            ->assertOk()
            ->assertSee('disetujui')
            ->assertSee('Silakan gunakan sesuai jadwal.')
            ->assertDontSee('Simpan putusan');
    }

    public function test_putusan_admin_tanpa_catatan_ditolak_validasi(): void
    {
        $this->actingAs($this->akun('admin'))
            ->from(route('permintaan.show', 'RS01'))
            ->patch(route('permintaan.putuskan', 'RS01'), ['status' => 'disetujui', 'catatan_admin' => ''])
            ->assertRedirect(route('permintaan.show', 'RS01'))
            ->assertSessionHasErrors('catatan_admin');

        $this->assertDatabaseHas('permintaans', ['kode' => 'RS01', 'status' => 'menunggu', 'catatan_admin' => null]);
    }

    // ===== Skenario 3: akses milik orang lain =====

    public function test_pemohon_1_tidak_dapat_membuka_detail_rs02_milik_pemohon_2(): void
    {
        $this->actingAs($this->akun('pemohon_1'))->get(route('permintaan.show', 'RS02'))
            ->assertForbidden()
            ->assertDontSee('Seminar proposal');
    }

    // ===== Skenario 4: aksi admin oleh pemohon =====

    public function test_pemohon_1_mengirim_langsung_aksi_persetujuan_rs01_ditolak_403(): void
    {
        $this->actingAs($this->akun('pemohon_1'))->patch(route('permintaan.putuskan', 'RS01'), [
            'status' => 'disetujui',
            'catatan_admin' => 'Setujui sendiri',
        ])->assertForbidden();

        $this->assertDatabaseHas('permintaans', ['kode' => 'RS01', 'status' => 'menunggu', 'catatan_admin' => null]);
    }

    // ===== Skenario 5: validasi input =====

    /**
     * @return array<string, array{0: array<string, mixed>, 1: string}>
     */
    public static function inputTidakValidProvider(): array
    {
        return [
            'ruang_id tidak ada' => [['ruang_id' => 999, 'catatan' => 'Rapat'], 'ruang_id'],
            'ruang_id kosong' => [['ruang_id' => '', 'catatan' => 'Rapat'], 'ruang_id'],
            'catatan kosong' => [['ruang_id' => 'RG02', 'catatan' => ''], 'catatan'],
            'catatan lebih dari 200 karakter' => [['ruang_id' => 'RG02', 'catatan' => str_repeat('a', 201)], 'catatan'],
        ];
    }

    /**
     * @param  array<string, mixed>  $input
     */
    #[DataProvider('inputTidakValidProvider')]
    public function test_input_tidak_valid_ditolak_dan_tidak_ada_permintaan_baru(array $input, string $fieldError): void
    {
        if ($input['ruang_id'] === 'RG02') {
            $input['ruang_id'] = Ruang::where('kode', 'RG02')->value('id');
        }

        $this->actingAs($this->akun('pemohon_1'))
            ->from(route('permintaan.create'))
            ->post(route('permintaan.store'), $input)
            ->assertRedirect(route('permintaan.create'))
            ->assertSessionHasErrors($fieldError);

        $this->assertDatabaseCount('permintaans', 2);
    }

    // ===== Skenario 6: pembatalan dan putusan ulang =====

    public function test_pemohon_1_membatalkan_permintaan_baru_miliknya_yang_menunggu(): void
    {
        $pemohon1 = $this->akun('pemohon_1');
        $permintaanBaru = Permintaan::factory()->for($pemohon1)->create(['kode' => 'RS03']);

        $this->actingAs($pemohon1)->delete(route('permintaan.destroy', $permintaanBaru))
            ->assertRedirect(route('permintaan.index'));

        $this->assertModelMissing($permintaanBaru);
    }

    public function test_pemohon_1_tidak_dapat_membatalkan_milik_pemohon_2(): void
    {
        $this->actingAs($this->akun('pemohon_1'))->delete(route('permintaan.destroy', 'RS02'))
            ->assertForbidden();

        $this->assertDatabaseHas('permintaans', ['kode' => 'RS02', 'status' => 'menunggu']);
    }

    public function test_putusan_final_rs01_tidak_dapat_diputuskan_ulang_atau_dibatalkan(): void
    {
        $admin = $this->akun('admin');
        $this->actingAs($admin)->patch(route('permintaan.putuskan', 'RS01'), [
            'status' => 'disetujui',
            'catatan_admin' => 'Disetujui.',
        ]);

        $this->actingAs($admin)->patch(route('permintaan.putuskan', 'RS01'), [
            'status' => 'ditolak',
            'catatan_admin' => 'Berubah pikiran.',
        ])->assertForbidden();

        $this->actingAs($this->akun('pemohon_1'))->delete(route('permintaan.destroy', 'RS01'))
            ->assertForbidden();

        $this->assertDatabaseHas('permintaans', ['kode' => 'RS01', 'status' => 'disetujui', 'catatan_admin' => 'Disetujui.']);
    }

    // ===== Keamanan tambahan =====

    public function test_catatan_berisi_tag_html_ditampilkan_sebagai_teks(): void
    {
        $pemohon1 = $this->akun('pemohon_1');
        Permintaan::factory()->for($pemohon1)->create([
            'kode' => 'RS03',
            'catatan' => '<script>alert("xss")</script>',
        ]);

        $this->actingAs($pemohon1)->get(route('permintaan.show', 'RS03'))
            ->assertOk()
            ->assertSee('&lt;script&gt;alert(&quot;xss&quot;)&lt;/script&gt;', false)
            ->assertDontSee('<script>alert("xss")</script>', false);
    }

    public function test_admin_tidak_dapat_membuat_permintaan(): void
    {
        $this->actingAs($this->akun('admin'))->get(route('permintaan.create'))->assertForbidden();
    }

    public function test_tamu_diarahkan_ke_login(): void
    {
        $this->get(route('permintaan.index'))->assertRedirect(route('login'));
        $this->get(route('permintaan.show', 'RS01'))->assertRedirect(route('login'));
    }

    private function akun(string $nama): User
    {
        return User::where('name', $nama)->firstOrFail();
    }
}
