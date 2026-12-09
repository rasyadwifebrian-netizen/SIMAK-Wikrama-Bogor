<?php

namespace Tests\Feature;

use App\Models\Jurusan;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SimakTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect(route('login'));
        $this->get(route('admin.dashboard'))->assertRedirect(route('login'));
        $this->get(route('guru.dashboard'))->assertRedirect(route('login'));
        $this->get(route('siswa.dashboard'))->assertRedirect(route('login'));
    }

    public function test_users_can_login_and_are_redirected_based_on_role(): void
    {
        $this->seed();

        // Admin login
        $response = $this->post(route('login.attempt'), [
            'login' => 'admin@smkwikrama.sch.id',
            'password' => 'password',
        ]);
        $response->assertRedirect(route('admin.dashboard'));
        $this->post(route('logout'))->assertRedirect(route('login'));

        // Guru login via NIP
        $response = $this->post(route('login.attempt'), [
            'login' => '198904122015031001',
            'password' => 'password',
        ]);
        $response->assertRedirect(route('guru.dashboard'));
        $this->post(route('logout'))->assertRedirect(route('login'));

        // Siswa login via email
        $response = $this->post(route('login.attempt'), [
            'login' => 'siswa@smkwikrama.sch.id',
            'password' => 'password',
        ]);
        $response->assertRedirect(route('siswa.dashboard'));
    }

    public function test_database_seeder_imports_the_replacement_student_roster(): void
    {
        $this->seed();

        $this->assertDatabaseCount('siswas', 34);
        $this->assertDatabaseHas('siswas', [
            'nis' => '12611587',
            'nama_lengkap' => 'Fahira Zaskya Salsabila',
            'jenis_kelamin' => 'P',
            'rombel' => 'PMN X-2',
        ]);
        $this->assertDatabaseMissing('siswas', ['nis' => '12209001']);
        $this->assertDatabaseHas('rayons', ['nama_rayon' => 'Cis 5']);
    }

    public function test_role_middleware_blocks_cross_role_access(): void
    {
        $this->seed();

        $siswaUser = User::where('email', 'siswa@smkwikrama.sch.id')->firstOrFail();
        $guruUser = User::where('email', 'guru@smkwikrama.sch.id')->firstOrFail();
        $adminUser = User::where('email', 'admin@smkwikrama.sch.id')->firstOrFail();

        $this->actingAs($siswaUser)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($siswaUser)->get(route('guru.dashboard'))->assertForbidden();

        $this->actingAs($guruUser)->get(route('admin.dashboard'))->assertForbidden();
        $this->actingAs($guruUser)->get(route('siswa.dashboard'))->assertForbidden();

        $this->actingAs($adminUser)->get(route('guru.dashboard'))->assertForbidden();
        $this->actingAs($adminUser)->get(route('siswa.dashboard'))->assertForbidden();
    }

    public function test_admin_can_create_siswa_and_automatically_creates_user_account(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();
        $jurusan = Jurusan::where('kode_jurusan', 'PPLG')->firstOrFail();
        $rayon = Rayon::firstOrFail();

        $response = $this->actingAs($admin)->post(route('admin.siswa.store'), [
            'nis' => '12209999',
            'nama_lengkap' => 'Bima Sakti Putra',
            'email' => 'bima.sakti@smkwikrama.sch.id',
            'jenis_kelamin' => 'L',
            'jurusan_id' => $jurusan->id,
            'rayon_id' => $rayon->id,
            'rombel' => 'pplg xi-3',
            'password' => 'rahasia123',
        ]);

        $response->assertRedirect(route('admin.siswa.index'));
        $this->assertDatabaseHas('users', [
            'email' => 'bima.sakti@smkwikrama.sch.id',
            'role' => 'siswa',
            'nis_nip' => '12209999',
        ]);
        $this->assertDatabaseHas('siswas', [
            'nis' => '12209999',
            'rombel' => 'PPLG XI-3',
        ]);
    }

    public function test_admin_can_filter_siswa_by_jurusan_and_rayon(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();
        $tjkt = Jurusan::where('kode_jurusan', 'TJKT')->firstOrFail();

        $response = $this->actingAs($admin)->get(route('admin.siswa.index', [
            'jurusan_id' => $tjkt->id,
        ]));

        $response->assertOk();
        $response->assertSee('M Al-Ghifari Saputro');
        $response->assertDontSee('Fahira Zaskya Salsabila');
    }

    public function test_guru_batch_grade_input_calculates_average_and_ketuntasan(): void
    {
        $this->seed();
        $guru = User::where('email', 'guru@smkwikrama.sch.id')->firstOrFail();
        $mapel = Mapel::where('kode_mapel', 'PWB-01')->firstOrFail(); // KKM = 78
        $siswa = Siswa::where('nis', '12611813')->firstOrFail();

        $response = $this->actingAs($guru)->post(route('guru.nilai.batch'), [
            'mapel_id' => $mapel->id,
            'rombel' => $siswa->rombel,
            'nilai' => [
                [
                    'siswa_id' => $siswa->id,
                    'nilai_tugas' => 70,
                    'nilai_uts' => 75,
                    'nilai_uas' => 74,
                ],
            ],
        ]);

        $response->assertRedirect(route('guru.nilai.index', [
            'mapel_id' => $mapel->id,
            'rombel' => $siswa->rombel,
        ]));

        // (70 + 75 + 74) / 3 = 73.00 < KKM 78 => Belum Tuntas
        $this->assertDatabaseHas('nilais', [
            'siswa_id' => $siswa->id,
            'mapel_id' => $mapel->id,
            'nilai_akhir' => 73.00,
            'keterangan' => 'Belum Tuntas',
        ]);
    }

    public function test_siswa_can_view_dashboard_and_transkrip_nilai(): void
    {
        $this->seed();
        $siswaUser = User::where('email', 'siswa@smkwikrama.sch.id')->firstOrFail();

        $this->actingAs($siswaUser)
            ->get(route('siswa.dashboard'))
            ->assertOk()
            ->assertSee('Fahira Zaskya Salsabila')
            ->assertSee('Cis 5');

        $this->actingAs($siswaUser)
            ->get(route('siswa.nilai.index'))
            ->assertOk()
            ->assertSee('Tuntas')
            ->assertSee('Remedial')
            ->assertSee('Cetak Laporan Nilai');
    }

    public function test_admin_crud_jurusan_rayon_mapel_guru_and_jadwal(): void
    {
        $this->seed();
        $admin = User::where('role', 'admin')->firstOrFail();

        $this->actingAs($admin)->post(route('admin.jurusan.store'), [
            'kode_jurusan' => 'RPL',
            'nama_jurusan' => 'Rekayasa Perangkat Lunak',
        ])->assertRedirect(route('admin.jurusan.index'));
        $this->assertDatabaseHas('jurusans', ['kode_jurusan' => 'RPL']);

        $this->actingAs($admin)->post(route('admin.rayon.store'), [
            'nama_rayon' => 'Sukasari 1',
            'pembimbing_rayon' => 'Eko Prasetyo, S.Pd.',
        ])->assertRedirect(route('admin.rayon.index'));
        $this->assertDatabaseHas('rayons', ['nama_rayon' => 'Sukasari 1']);

        $this->actingAs($admin)->post(route('admin.mapel.store'), [
            'kode_mapel' => 'PKK-08',
            'nama_mapel' => 'Produk Kreatif dan Kewirausahaan',
            'kkm' => 78,
        ])->assertRedirect(route('admin.mapel.index'));
        $this->assertDatabaseHas('mapels', ['kode_mapel' => 'PKK-08', 'kkm' => 78]);

        $this->actingAs($admin)->post(route('admin.guru.store'), [
            'name' => 'Yudi Gunawan, M.Kom.',
            'nis_nip' => '199001012020011001',
            'email' => 'yudi@smkwikrama.sch.id',
            'password' => 'password123',
        ])->assertRedirect(route('admin.guru.index'));
        $this->assertDatabaseHas('users', ['email' => 'yudi@smkwikrama.sch.id', 'role' => 'guru']);
    }

    public function test_guru_can_view_rekap_and_update_individual_nilai(): void
    {
        $this->seed();
        $guru = User::where('email', 'guru@smkwikrama.sch.id')->firstOrFail();
        $nilai = Nilai::firstOrFail();

        $this->actingAs($guru)
            ->get(route('guru.nilai.rekap'))
            ->assertOk();

        $this->actingAs($guru)
            ->get(route('guru.nilai.edit', $nilai))
            ->assertOk();

        $this->actingAs($guru)->put(route('guru.nilai.update', $nilai), [
            'nilai_tugas' => 90,
            'nilai_uts' => 90,
            'nilai_uas' => 90,
        ])->assertRedirect(route('guru.nilai.rekap', ['mapel_id' => $nilai->mapel_id]));

        $this->assertDatabaseHas('nilais', [
            'id' => $nilai->id,
            'nilai_akhir' => 90.00,
            'keterangan' => 'Tuntas',
        ]);
    }
}
