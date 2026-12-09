<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AutentikasiController extends Controller
{
    /**
     * Tampilkan halaman masuk sesuai portal peran ('kasir' atau 'admin').
     */
    public function tampilkanFormMasuk(string $peran = 'kasir'): View
    {
        return view('autentikasi.masuk', [
            'portal' => $this->konfigurasiPortal($peran),
        ]);
    }

    /**
     * Proses autentikasi masuk sesuai portal peran ('kasir' atau 'admin').
     */
    public function prosesMasuk(Request $request, string $peran = 'kasir'): RedirectResponse
    {
        $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z\s]+$/',
            ],
            'kata_sandi' => ['required', 'string'],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username hanya boleh berupa huruf, tidak boleh mengandung angka atau simbol.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
        ]);

        $pengguna = Pengguna::where('nama', trim($request->username))->first();

        if (! $pengguna || ! Hash::check($request->kata_sandi, $pengguna->kata_sandi)) {
            return back()->withInput($request->only('username'))->withErrors([
                'username' => 'Username atau kata sandi yang Anda masukkan tidak sesuai.',
            ]);
        }

        if ($pengguna->peran !== $peran) {
            $pesanPeran = $peran === 'admin'
                ? 'Akun ini terdaftar sebagai Kasir. Silakan masuk melalui portal Login Kasir.'
                : 'Akun ini terdaftar sebagai Administrator. Silakan masuk melalui portal /admin/login.';

            return back()->withInput($request->only('username'))->withErrors([
                'username' => $pesanPeran,
            ]);
        }

        Auth::login($pengguna, $request->boolean('ingat_saya'));
        $request->session()->regenerate();

        return $this->arahkanSesuaiPeran($pengguna)
            ->with('pesan_sukses', "Selamat datang kembali, {$pengguna->nama}!");
    }

    /**
     * Tampilkan halaman pendaftaran akun baru sesuai portal peran.
     */
    public function tampilkanFormDaftar(string $peran = 'kasir'): View
    {
        return view('autentikasi.daftar', [
            'portal' => $this->konfigurasiPortal($peran),
        ]);
    }

    /**
     * Proses registrasi akun baru sesuai portal peran ('kasir' atau 'admin').
     */
    public function prosesDaftar(Request $request, string $peran = 'kasir'): RedirectResponse
    {
        $request->validate([
            'username' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-zA-Z\s]+$/',
                'unique:pengguna,nama',
            ],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:pengguna,email',
            ],
            'kata_sandi' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username hanya boleh berupa huruf, tidak boleh mengandung angka atau simbol.',
            'username.unique' => 'Username ini sudah digunakan oleh akun lain.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email ini sudah terdaftar dalam sistem.',
            'kata_sandi.required' => 'Kata sandi wajib diisi.',
            'kata_sandi.min' => 'Kata sandi minimal berjumlah 8 karakter.',
            'kata_sandi.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ]);

        $pengguna = Pengguna::create([
            'nama' => trim($request->username),
            'email' => strtolower(trim($request->email)),
            'kata_sandi' => $request->kata_sandi,
            'peran' => $peran === 'admin' ? 'admin' : 'kasir',
        ]);

        Auth::login($pengguna);
        $request->session()->regenerate();

        return $this->arahkanSesuaiPeran($pengguna)
            ->with('pesan_sukses', "Pendaftaran berhasil! Selamat datang di Kafeina, {$pengguna->nama}.");
    }

    /**
     * Tampilkan halaman lupa kata sandi sesuai portal peran.
     */
    public function tampilkanFormLupaSandi(string $peran = 'kasir'): View
    {
        return view('autentikasi.lupa-sandi', [
            'portal' => $this->konfigurasiPortal($peran),
        ]);
    }

    /**
     * Proses pembaruan kata sandi sesuai portal peran.
     */
    public function prosesLupaSandi(Request $request, string $peran = 'kasir'): RedirectResponse
    {
        $request->validate([
            'username' => [
                'required',
                'string',
                'regex:/^[a-zA-Z\s]+$/',
            ],
            'email' => [
                'required',
                'string',
                'email',
            ],
            'kata_sandi_baru' => [
                'required',
                'string',
                'min:8',
                'confirmed',
            ],
        ], [
            'username.required' => 'Username wajib diisi.',
            'username.regex' => 'Username hanya boleh berupa huruf, tidak boleh mengandung angka atau simbol.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'kata_sandi_baru.required' => 'Kata sandi baru wajib diisi.',
            'kata_sandi_baru.min' => 'Kata sandi baru minimal berjumlah 8 karakter.',
            'kata_sandi_baru.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $pengguna = Pengguna::where('nama', trim($request->username))
            ->where('email', strtolower(trim($request->email)))
            ->where('peran', $peran)
            ->first();

        if (! $pengguna) {
            $labelPeran = $peran === 'admin' ? 'Administrator' : 'Kasir';

            return back()->withInput($request->only('username', 'email'))->withErrors([
                'username' => "Akun {$labelPeran} dengan kombinasi username dan email tersebut tidak ditemukan.",
            ]);
        }

        $pengguna->update([
            'kata_sandi' => $request->kata_sandi_baru,
        ]);

        $portal = $this->konfigurasiPortal($peran);

        return redirect()->route($portal['rute_masuk'])
            ->with('pesan_sukses', 'Kata sandi berhasil diperbarui! Silakan masuk dengan kata sandi baru Anda.');
    }

    /**
     * Keluar dari sesi login dan arahkan ke portal login sesuai peran sebelumnya.
     */
    public function keluar(Request $request): RedirectResponse
    {
        $adalahAdmin = Auth::user()?->isAdmin() ?? false;

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $ruteTujuan = $adalahAdmin ? 'admin.login' : 'login';

        return redirect()->route($ruteTujuan)
            ->with('pesan_sukses', 'Anda telah berhasil keluar dari sistem POS.');
    }

    /**
     * Pengalihan rute sesuai peran pengguna.
     */
    private function arahkanSesuaiPeran(Pengguna $pengguna): RedirectResponse
    {
        if ($pengguna->isAdmin()) {
            return redirect()->route('admin.dasbor');
        }

        return redirect()->route('kasir.dasbor');
    }

    /**
     * Metadata konfigurasi tampilan portal autentikasi agar view 100% reusable untuk Kasir dan Admin.
     *
     * @return array<string, string>
     */
    private function konfigurasiPortal(string $peran): array
    {
        if ($peran === 'admin') {
            return [
                'peran' => 'admin',
                'lencana' => 'PORTAL ADMINISTRATOR',
                'subjudul_masuk' => 'Masuk ke panel pengelolaan menu, stok & laporan.',
                'subjudul_daftar' => 'Buat akun administrator baru untuk kedai.',
                'subjudul_lupa' => 'Atur ulang kata sandi akun administrator.',
                'placeholder_username' => 'Contoh: Admin Kedai',
                'rute_masuk' => 'admin.login',
                'rute_masuk_proses' => 'admin.login.proses',
                'rute_daftar' => 'admin.daftar',
                'rute_daftar_proses' => 'admin.daftar.proses',
                'rute_lupa' => 'admin.lupa-sandi',
                'rute_lupa_proses' => 'admin.lupa-sandi.proses',
            ];
        }

        return [
            'peran' => 'kasir',
            'lencana' => 'PORTAL KASIR POS',
            'subjudul_masuk' => 'Masuk ke terminal transaksi kasir kedai.',
            'subjudul_daftar' => 'Daftarkan akun kasir baru untuk melayani pesanan.',
            'subjudul_lupa' => 'Atur ulang kata sandi akun kasir.',
            'placeholder_username' => 'Contoh: Kasir Kedai',
            'rute_masuk' => 'login',
            'rute_masuk_proses' => 'login.proses',
            'rute_daftar' => 'daftar',
            'rute_daftar_proses' => 'daftar.proses',
            'rute_lupa' => 'lupa-sandi',
            'rute_lupa_proses' => 'lupa-sandi.proses',
        ];
    }
}
