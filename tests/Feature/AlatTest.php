<?php

namespace Tests\Feature;

use App\Models\Alat;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AlatTest extends TestCase
{
    use RefreshDatabase;

    protected bool $seed = true;

    private function masuk(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'admin123'])
            ->assertRedirect(route('admin.beranda'));
    }

    public function test_halaman_publik_tampil(): void
    {
        $this->get('/')->assertOk()->assertSee('Nada Studio');
        $this->get('/katalog')->assertOk()->assertSee('Semua unit dalam satu daftar');
        $this->get('/tentang')->assertOk();
        $this->get('/alat/ALT001')->assertOk()->assertSee('Gitar Elektrik Semi Hollow');
    }

    public function test_admin_terkunci_tanpa_login(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));
        $this->get('/admin/alat')->assertRedirect(route('login'));
        $this->get('/admin/laporan/pdf')->assertRedirect(route('login'));
    }

    public function test_login_salah_ditolak(): void
    {
        $this->post('/login', ['username' => 'admin', 'password' => 'sandi-panjang-salah'])
            ->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_login_benar_membuka_panel(): void
    {
        $this->masuk();
        $this->assertAuthenticated();
        $this->get('/admin')->assertOk()->assertSee('Total unit tercatat');
    }

    public function test_validasi_form_kosong(): void
    {
        $this->masuk();
        $this->post('/admin/alat', [])->assertSessionHasErrors([
            'nama_alat', 'jenis', 'kondisi', 'status', 'merk', 'harga_sewa',
        ]);
        $this->assertSame(18, Alat::count());
    }

    public function test_validasi_jenis_dan_gambar_salah(): void
    {
        $this->masuk();
        $this->post('/admin/alat', [
            'nama_alat' => 'Ab',
            'jenis' => 'Tidak Ada',
            'kondisi' => 'Baik',
            'status' => 'Tersedia',
            'merk' => 'X',
            'harga_sewa' => 'seratus',
        ])->assertSessionHasErrors(['nama_alat', 'jenis', 'merk', 'harga_sewa']);
    }

    public function test_tambah_alat_dengan_gambar(): void
    {
        Storage::fake('public');
        $this->masuk();

        $this->post('/admin/alat', [
            'nama_alat' => 'Mikrofon Uji',
            'jenis' => 'Mikrofon',
            'kondisi' => 'Baik',
            'status' => 'Tersedia',
            'merk' => 'Sennheiser',
            'harga_sewa' => 88000,
            'gambar' => UploadedFile::fake()->image('uji.jpg', 800, 800),
        ])->assertRedirect(route('admin.alat.index'));

        $alat = Alat::where('nama_alat', 'Mikrofon Uji')->firstOrFail();
        $this->assertSame('ALT019', $alat->kode_alat);
        $this->assertNotNull($alat->gambar);
        Storage::disk('public')->assertExists($alat->gambar);
    }

    public function test_ubah_alat_mengganti_gambar(): void
    {
        Storage::fake('public');
        $this->masuk();

        $awal = Alat::firstOrFail();
        $berkasLama = $awal->gambar;

        $this->put('/admin/alat/'.$awal->id, [
            'nama_alat' => 'Nama Baru',
            'jenis' => $awal->jenis,
            'kondisi' => 'Perlu Servis',
            'status' => 'Diperbaiki',
            'merk' => $awal->merk,
            'harga_sewa' => 99000,
            'gambar' => UploadedFile::fake()->image('baru.png', 600, 600),
        ])->assertRedirect(route('admin.alat.index'));

        $awal->refresh();
        $this->assertSame('Nama Baru', $awal->nama_alat);
        $this->assertSame(99000, $awal->harga_sewa);
        $this->assertNotSame($berkasLama, $awal->gambar);
        Storage::disk('public')->assertMissing($berkasLama);
    }

    public function test_hapus_alat(): void
    {
        Storage::fake('public');
        $this->masuk();
        $alat = Alat::firstOrFail();

        $this->delete('/admin/alat/'.$alat->id)
            ->assertRedirect(route('admin.alat.index'));

        $this->assertDatabaseMissing('alat', ['id' => $alat->id]);
        $this->assertSame(17, Alat::count());
    }

    public function test_laporan_pdf_terunduh(): void
    {
        $this->masuk();
        $res = $this->get('/admin/laporan/pdf');

        $res->assertOk();
        $this->assertStringStartsWith('%PDF', $res->getContent());
    }

    public function test_filter_dan_pencarian(): void
    {
        $this->masuk();
        $this->get('/admin/alat?jenis=Drum')->assertOk()->assertSee('Drum Set AQ2 Stage');
        $this->get('/katalog?cari=Fender')->assertOk()->assertSee('Combo Twin Reverb');
    }

    public function test_keluar_mengakhiri_sesi(): void
    {
        $this->masuk();
        $this->post('/keluar')->assertRedirect(route('publik.beranda'));
        $this->assertGuest();
        $this->get('/admin')->assertRedirect(route('login'));
    }
}