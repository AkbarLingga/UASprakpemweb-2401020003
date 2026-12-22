<?php

namespace Tests\Feature\Http\Controllers\Auth;

use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    protected bool $seed = true;

    public function test_akun_seeder_menyimpan_password_sebagai_hash(): void
    {
        $admin = User::where('email', 'admin@uas.test')->firstOrFail();

        $this->assertNotSame('password', $admin->password);
        $this->assertTrue(Hash::check('password', $admin->password));
    }

    public function test_login_berhasil_mengarah_ke_daftar_permintaan(): void
    {
        $this->post(route('login.proses'), ['email' => 'pemohon_1@uas.test', 'password' => 'password'])
            ->assertRedirect(route('permintaan.index'));

        $this->assertAuthenticatedAs(User::where('email', 'pemohon_1@uas.test')->firstOrFail());
    }

    public function test_login_dengan_password_salah_ditolak(): void
    {
        $this->from(route('login'))
            ->post(route('login.proses'), ['email' => 'pemohon_1@uas.test', 'password' => 'salah'])
            ->assertRedirect(route('login'))
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_mengakhiri_session(): void
    {
        $this->actingAs(User::where('email', 'admin@uas.test')->firstOrFail())
            ->post(route('logout'))
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }
}
