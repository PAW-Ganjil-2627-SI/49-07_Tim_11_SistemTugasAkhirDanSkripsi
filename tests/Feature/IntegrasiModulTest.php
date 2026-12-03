<?php

namespace Tests\Feature;

use App\Models\DaftarDosen;
use App\Models\Mahasiswa;
use App\Models\Pengajuan;
use App\Models\PengajuanPembimbing;
use App\Models\TopikDosen;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

/**
 * Memastikan tiga modul berjalan bersama dalam satu web:
 *  A. Topik & Bidang Minat (Rasya)
 *  B. Pengajuan Dosen Pembimbing (Aksa)
 *  C. Data Mahasiswa (Fatih)
 */
class IntegrasiModulTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    public function test_login_dengan_username_dan_email(): void
    {
        $akun = ['admin1', 'dosen1', 'mahasiswa1', 'staff1', 'admin@mail.com', 'petugas@mail.com'];

        foreach ($akun as $login) {
            $this->post('/login', ['username' => $login, 'password' => 'password'])
                ->assertRedirect('/dashboard');
            $this->assertAuthenticated();
            $this->post('/logout');
        }

        $this->post('/login', ['username' => 'admin1', 'password' => 'salah'])->assertSessionHasErrors('username');
        $this->assertGuest();
    }

    public function test_registrasi_hanya_membuat_akun_mahasiswa(): void
    {
        $this->post('/register', [
            'nama' => 'Mahasiswa Baru', 'username' => 'mhsbaru',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
            'role' => 'admin', // dicoba disisipkan, harus diabaikan
        ])->assertRedirect('/dashboard');

        $this->assertSame('mahasiswa', User::where('username', 'mhsbaru')->value('role'));
    }

    /**
     * Membuka SEMUA halaman GET yang boleh diakses setiap role dan memastikan tidak ada error.
     */
    public function test_semua_halaman_bisa_dibuka_sesuai_role(): void
    {
        $topik = TopikDosen::first();
        $param = [
            'bidangMinat' => 1, 'periode' => 1, 'topik' => $topik->id, 'mandiri' => 1,
            'id' => 1, 'nim' => Mahasiswa::first()->nim,
        ];

        // Siapkan satu topik mandiri agar halaman edit mandiri punya data
        $this->actingAs($this->user('mahasiswa1'))->post(route('mahasiswa.mandiri.store'), [
            'dosen_id' => $this->user('dosen1')->id, 'bidang_minat_id' => 1,
            'judul' => 'Topik Mandiri Uji', 'deskripsi' => 'Deskripsi topik mandiri untuk pengujian.',
        ]);

        $aksesRole = [
            'admin1'     => ['dashboard', 'admin.', 'pembimbing.', 'data-mahasiswa.'],
            'staff1'     => ['dashboard', 'pembimbing.', 'data-mahasiswa.'],
            'dosen1'     => ['dashboard', 'dosen.'],
            'mahasiswa1' => ['dashboard', 'mahasiswa.'],
        ];

        $dibuka = 0;
        foreach ($aksesRole as $username => $prefixes) {
            $user = $this->user($username);
            foreach (Route::getRoutes() as $route) {
                $nama = $route->getName();
                if (! $nama || ! in_array('GET', $route->methods()) || str_starts_with($route->uri(), 'api')) {
                    continue;
                }
                if (! collect($prefixes)->contains(fn ($p) => $nama === $p || str_starts_with($nama, $p))) {
                    continue;
                }
                $url = route($nama, array_intersect_key($param, array_flip($route->parameterNames())));
                $res = $this->actingAs($user)->get($url);
                $this->assertSame(200, $res->status(), "$username gagal membuka $url (status {$res->status()})");

                // Navigasi utama selalu ada
                $res->assertSee(route('dashboard'), false);
                $dibuka++;
            }
        }

        $this->assertGreaterThan(30, $dibuka);
    }

    public function test_navigasi_antar_modul_untuk_admin_dan_staff(): void
    {
        foreach (['admin1', 'staff1'] as $username) {
            $res = $this->actingAs($this->user($username))->get('/dashboard')->assertOk();
            $res->assertSee(route('pembimbing.pengajuan.index'), false)
                ->assertSee(route('data-mahasiswa.index'), false);
        }

        $this->actingAs($this->user('admin1'))->get('/dashboard')
            ->assertSee(route('admin.bidang-minat.index'), false);

        // Identitas pemilik modul di footer berganti sesuai modul
        $this->actingAs($this->user('admin1'))->get(route('admin.bidang-minat.index'))->assertSee('Mohamad Rasya Dharmawan');
        $this->actingAs($this->user('admin1'))->get(route('pembimbing.pengajuan.index'))->assertSee('Muhammad Laksmana Kartanegara');
        $this->actingAs($this->user('admin1'))->get(route('data-mahasiswa.index'))->assertSee('Muhammad Fatih Wicaksono');
    }

    public function test_hak_akses_antar_role(): void
    {
        $this->actingAs($this->user('staff1'))->get(route('admin.bidang-minat.index'))->assertForbidden();
        $this->actingAs($this->user('mahasiswa1'))->get(route('pembimbing.pengajuan.index'))->assertForbidden();
        $this->actingAs($this->user('mahasiswa1'))->get(route('data-mahasiswa.index'))->assertForbidden();
        $this->actingAs($this->user('dosen1'))->get(route('data-mahasiswa.index'))->assertForbidden();
        $this->actingAs($this->user('staff1'))->get(route('mahasiswa.katalog.index'))->assertForbidden();

        foreach (['/pembimbing/pengajuan', '/data-mahasiswa', '/admin/bidang-minat', '/mahasiswa/katalog'] as $url) {
            auth()->logout();
            $this->get($url)->assertRedirect('/login');
        }
    }

    public function test_url_mahasiswa_katalog_tidak_bentrok_dengan_data_mahasiswa(): void
    {
        $this->actingAs($this->user('mahasiswa1'))->get('/mahasiswa/katalog')
            ->assertOk()->assertSee('Katalog');
        $this->actingAs($this->user('admin1'))->get('/data-mahasiswa/102022500001')
            ->assertOk()->assertSee('Mahasiswa Satu');
    }

    public function test_crud_pengajuan_pembimbing_dan_daftar_dosen(): void
    {
        $this->actingAs($this->user('staff1'));

        $this->post(route('pembimbing.dosen.store'), ['nama_dosen' => 'Dr. Uji Coba, M.Kom.'])
            ->assertRedirect(route('pembimbing.dosen.index'));
        $dosen = DaftarDosen::where('nama', 'Dr. Uji Coba, M.Kom.')->firstOrFail();

        $this->put(route('pembimbing.dosen.update', $dosen->id), ['nama_dosen' => 'Dr. Uji Coba, M.Kom., Ph.D.'])
            ->assertRedirect(route('pembimbing.dosen.index'));

        $this->post(route('pembimbing.pengajuan.store'), [
            'nama_mahasiswa' => 'Mahasiswa Tiga', 'nim' => '102022500003',
            'judul_ta' => 'Judul Uji', 'dosen_pembimbing' => 'Dr. Uji Coba, M.Kom., Ph.D.',
        ])->assertRedirect(route('pembimbing.pengajuan.index'));
        $p = PengajuanPembimbing::where('nim_mhs', '102022500003')->firstOrFail();
        $this->assertSame('Pending', $p->fresh()->status);
        $this->assertNotNull($p->waktu_submit);

        $this->put(route('pembimbing.pengajuan.update', $p->id), [
            'nama_mahasiswa' => 'Mahasiswa Tiga', 'nim' => '102022500003',
            'judul_ta' => 'Judul Uji Diubah', 'dosen_pembimbing' => 'Dr. Uji Coba, M.Kom., Ph.D.',
        ])->assertRedirect(route('pembimbing.pengajuan.index'));
        $this->assertSame('Judul Uji Diubah', $p->fresh()->judul_ta);

        $this->post(route('pembimbing.pengajuan.store'), [])->assertSessionHasErrors(['nama_mahasiswa', 'nim', 'judul_ta', 'dosen_pembimbing']);

        // Staff tidak boleh menghapus
        $this->delete(route('pembimbing.pengajuan.destroy', $p->id))->assertForbidden();
        $this->delete(route('pembimbing.dosen.destroy', $dosen->id))->assertForbidden();

        // Admin boleh menghapus
        $this->actingAs($this->user('admin1'));
        $this->delete(route('pembimbing.pengajuan.destroy', $p->id))->assertRedirect(route('pembimbing.pengajuan.index'));
        $this->delete(route('pembimbing.dosen.destroy', $dosen->id))->assertRedirect(route('pembimbing.dosen.index'));
        $this->assertDatabaseMissing('pengajuan_pembimbing', ['id' => $p->id]);
        $this->assertDatabaseMissing('daftar_dosen', ['id' => $dosen->id]);
    }

    public function test_crud_data_mahasiswa(): void
    {
        $this->actingAs($this->user('staff1'));
        $data = ['nim' => '102022500099', 'nama' => 'Mahasiswa Uji', 'angkatan' => '2023', 'sks' => 100, 'status' => 'Aktif TA'];

        $this->post(route('data-mahasiswa.store'), $data)->assertRedirect(route('data-mahasiswa.index'));
        $this->assertDatabaseHas('mahasiswa', ['nim' => '102022500099']);

        // NIM duplikat ditolak dengan pesan, bukan error 500
        $this->post(route('data-mahasiswa.store'), $data)->assertSessionHasErrors('nim');

        $this->put(route('data-mahasiswa.update', '102022500099'), array_merge($data, ['sks' => 130, 'status' => 'Cuti']))
            ->assertRedirect(route('data-mahasiswa.index'));
        $this->assertDatabaseHas('mahasiswa', ['nim' => '102022500099', 'sks' => 130, 'status' => 'Cuti']);

        $this->get(route('data-mahasiswa.show', '102022500099'))->assertOk()->assertSee('Mahasiswa Uji');

        $this->delete(route('data-mahasiswa.destroy', '102022500099'))->assertForbidden();
        $this->actingAs($this->user('admin1'))->delete(route('data-mahasiswa.destroy', '102022500099'))
            ->assertRedirect(route('data-mahasiswa.index'));
        $this->assertDatabaseMissing('mahasiswa', ['nim' => '102022500099']);
    }

    public function test_alur_utama_modul_topik_tetap_berjalan(): void
    {
        $topik = TopikDosen::first();

        // Mahasiswa apply ke topik dosen
        $this->actingAs($this->user('mahasiswa1'))->post(route('mahasiswa.katalog.apply', $topik))->assertRedirect();
        $pengajuan = Pengajuan::where('topik_dosen_id', $topik->id)->firstOrFail();
        $this->assertSame('menunggu', $pengajuan->status);

        // Dosen pemilik topik menyetujui
        $dosen = User::find($topik->dosen_id);
        $this->actingAs($dosen)->patch(route('dosen.pengajuan.approve', $pengajuan))->assertRedirect();
        $this->assertSame('diterima', $pengajuan->fresh()->status);

        // Admin melihat monitoring topik
        $this->actingAs($this->user('admin1'))->get(route('admin.topik.show', $topik))->assertOk();
    }

    public function test_api_ketiga_modul(): void
    {
        $this->getJson('/api/bidang-minat')->assertOk()->assertJsonPath('success', true);

        $this->getJson('/api/mahasiswa')->assertOk()->assertJsonCount(2, 'data');
        $this->postJson('/api/mahasiswa', ['nim' => '1020225000AP', 'nama' => 'Via API'])->assertCreated();

        $this->getJson('/api/pengajuan-pembimbing')->assertOk()->assertJsonPath('status', true);
        $id = $this->postJson('/api/pengajuan-pembimbing', [
            'nama_mhs' => 'API', 'nim_mhs' => '1', 'judul_ta' => 'Judul API', 'dosen_pilih' => 'Dr. Andi Pratama, S.Kom., M.Kom.',
        ])->assertCreated()->json('data.id');
        $this->putJson("/api/pengajuan-pembimbing/$id", ['status' => 'Disetujui', 'kolom_asal' => 'x'])->assertOk();
        $this->assertSame('Disetujui', PengajuanPembimbing::find($id)->status);
        $this->deleteJson("/api/pengajuan-pembimbing/$id")->assertOk();
        $this->getJson("/api/pengajuan-pembimbing/$id")->assertNotFound();
    }

    public function test_seeder_bisa_dijalankan_ulang(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->assertSame(8, User::count());
        $this->assertSame(3, DaftarDosen::count());
        $this->assertSame(2, Mahasiswa::count());
        $this->assertSame(1, PengajuanPembimbing::count());
    }
}
