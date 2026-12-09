<?php

namespace Tests\Feature;

use App\Models\Pengguna;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AutentikasiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_halaman_autentikasi_kasir_dapat_dibuka_tanpa_kotak_akun_demo(): void
    {
        $responseMasuk = $this->get('/masuk');
        $responseMasuk->assertStatus(200);
        $responseMasuk->assertSee('wadahToastAtelier');
        $responseMasuk->assertSee('PORTAL KASIR POS');
        $responseMasuk->assertSee('Username Kasir');
        $responseMasuk->assertDontSee('Akun Staf Tersedia');
        $responseMasuk->assertDontSee('password123');
        $responseMasuk->assertHeader('Cache-Control', 'max-age=0, must-revalidate, no-cache, no-store, private');

        $this->get('/daftar')->assertStatus(200)->assertSee('DAFTAR KASIR');
        $this->get('/lupa-sandi')->assertStatus(200)->assertSee('PERBARUI KATA SANDI');
    }

    public function test_halaman_autentikasi_admin_terpisah_di_admin_login(): void
    {
        $responseMasuk = $this->get('/admin/login');
        $responseMasuk->assertStatus(200);
        $responseMasuk->assertSee('PORTAL ADMINISTRATOR');
        $responseMasuk->assertSee('Username Admin');
        $responseMasuk->assertDontSee('Akun Staf Tersedia');

        $this->get('/admin/daftar')->assertStatus(200)->assertSee('DAFTAR ADMIN');
        $this->get('/admin/lupa-sandi')->assertStatus(200)->assertSee('PERBARUI KATA SANDI');
    }

    public function test_username_mengandung_angka_atau_simbol_ditolak_di_semua_form(): void
    {
        $this->post('/masuk', ['username' => 'Kasir123', 'kata_sandi' => 'password123'])
            ->assertSessionHasErrors(['username']);

        $this->post('/admin/login', ['username' => 'Admin@gmail.com', 'kata_sandi' => 'password123'])
            ->assertSessionHasErrors(['username']);

        $this->post('/daftar', [
            'username' => 'Kasir01',
            'email' => 'kasirbaru@kedai.com',
            'kata_sandi' => 'password123',
            'kata_sandi_confirmation' => 'password123',
        ])->assertSessionHasErrors(['username']);

        $this->post('/admin/daftar', [
            'username' => 'Admin99',
            'email' => 'adminbaru@kedai.com',
            'kata_sandi' => 'password123',
            'kata_sandi_confirmation' => 'password123',
        ])->assertSessionHasErrors(['username']);

        $this->post('/lupa-sandi', [
            'username' => 'Kasir22',
            'email' => 'kasir@kedai.com',
            'kata_sandi_baru' => 'passwordbaru123',
            'kata_sandi_baru_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors(['username']);

        $this->post('/admin/lupa-sandi', [
            'username' => 'Admin02',
            'email' => 'admin@kedai.com',
            'kata_sandi_baru' => 'passwordbaru123',
            'kata_sandi_baru_confirmation' => 'passwordbaru123',
        ])->assertSessionHasErrors(['username']);
    }

    public function test_admin_berhasil_login_lewat_portal_admin_dan_kasir_lewat_portal_kasir(): void
    {
        $this->post('/admin/login', [
            'username' => 'Admin Kedai',
            'kata_sandi' => 'password123',
        ])->assertRedirect('/admin/dasbor');
        $this->assertAuthenticated();
        $this->assertEquals('admin', auth()->user()->peran);

        $this->post('/keluar')->assertRedirect('/admin/login');
        $this->assertGuest();

        $this->post('/masuk', [
            'username' => 'Kasir Kedai',
            'kata_sandi' => 'password123',
            'ingat_saya' => '1',
        ])->assertRedirect('/kasir/dasbor');
        $this->assertAuthenticated();
        $this->assertEquals('kasir', auth()->user()->peran);
        $this->assertNotNull(auth()->user()->remember_token);
    }

    public function test_portal_login_memisahkan_peran_admin_dan_kasir(): void
    {
        $this->post('/masuk', [
            'username' => 'Admin Kedai',
            'kata_sandi' => 'password123',
        ])->assertSessionHasErrors(['username']);
        $this->assertGuest();

        $this->post('/admin/login', [
            'username' => 'Kasir Kedai',
            'kata_sandi' => 'password123',
        ])->assertSessionHasErrors(['username']);
        $this->assertGuest();
    }

    public function test_pengguna_sudah_login_tidak_dapat_kembali_ke_halaman_login_sebelum_logout(): void
    {
        $admin = Pengguna::where('peran', 'admin')->first();
        $this->actingAs($admin)->get('/admin/login')->assertRedirect('/admin/dasbor');
        $this->actingAs($admin)->get('/masuk')->assertRedirect('/admin/dasbor');
        $this->actingAs($admin)->get('/admin/daftar')->assertRedirect('/admin/dasbor');
        $this->actingAs($admin)->get('/admin/lupa-sandi')->assertRedirect('/admin/dasbor');

        $kasir = Pengguna::where('peran', 'kasir')->first();
        $this->actingAs($kasir)->get('/masuk')->assertRedirect('/kasir/dasbor');
        $this->actingAs($kasir)->get('/daftar')->assertRedirect('/kasir/dasbor');
        $this->actingAs($kasir)->get('/lupa-sandi')->assertRedirect('/kasir/dasbor');
        $this->actingAs($kasir)->get('/admin/login')->assertRedirect('/kasir/dasbor');
    }

    public function test_middleware_memblokir_akses_lintas_peran_dan_tamu(): void
    {
        $this->get('/admin/dasbor')->assertRedirect('/admin/login');
        $this->get('/kasir/dasbor')->assertRedirect('/masuk');

        $kasir = Pengguna::where('peran', 'kasir')->first();
        $this->actingAs($kasir)->get('/admin/dasbor')->assertRedirect('/kasir/dasbor');
        $this->actingAs($kasir)->get('/admin/produk')->assertRedirect('/kasir/dasbor');

        $admin = Pengguna::where('peran', 'admin')->first();
        $this->actingAs($admin)->get('/kasir/dasbor')->assertRedirect('/admin/dasbor');
    }

    public function test_registrasi_kasir_dan_admin_terpisah_berhasil(): void
    {
        $this->post('/daftar', [
            'username' => 'Kasir Baru Atelier',
            'email' => 'kasir.atelier@kedai.com',
            'kata_sandi' => 'password123',
            'kata_sandi_confirmation' => 'password123',
        ])->assertRedirect('/kasir/dasbor');

        $this->assertDatabaseHas('pengguna', [
            'email' => 'kasir.atelier@kedai.com',
            'peran' => 'kasir',
        ]);

        $this->post('/keluar')->assertRedirect('/masuk');

        $this->post('/admin/daftar', [
            'username' => 'Admin Baru Atelier',
            'email' => 'admin.atelier@kedai.com',
            'kata_sandi' => 'password123',
            'kata_sandi_confirmation' => 'password123',
        ])->assertRedirect('/admin/dasbor');

        $this->assertDatabaseHas('pengguna', [
            'email' => 'admin.atelier@kedai.com',
            'peran' => 'admin',
        ]);
    }

    public function test_lupa_sandi_kasir_dan_admin_berhasil(): void
    {
        $this->post('/lupa-sandi', [
            'username' => 'Kasir Kedai',
            'email' => 'kasir@kedai.com',
            'kata_sandi_baru' => 'sandiKasirBaru',
            'kata_sandi_baru_confirmation' => 'sandiKasirBaru',
        ])->assertRedirect('/masuk')->assertSessionHas('pesan_sukses');

        $this->post('/admin/lupa-sandi', [
            'username' => 'Admin Kedai',
            'email' => 'admin@kedai.com',
            'kata_sandi_baru' => 'sandiAdminBaru',
            'kata_sandi_baru_confirmation' => 'sandiAdminBaru',
        ])->assertRedirect('/admin/login')->assertSessionHas('pesan_sukses');
    }
}
