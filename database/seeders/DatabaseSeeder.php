<?php

namespace Database\Seeders;

use App\Models\Jadwal;
use App\Models\Jurusan;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        // 1. Jurusan Keahlian SMK Wikrama Bogor
        $jurusansData = [
            ['kode_jurusan' => 'PPLG', 'nama_jurusan' => 'Pengembangan Perangkat Lunak dan Gim'],
            ['kode_jurusan' => 'TJKT', 'nama_jurusan' => 'Teknik Jaringan Komputer dan Telekomunikasi'],
            ['kode_jurusan' => 'DKV', 'nama_jurusan' => 'Desain Komunikasi Visual'],
            ['kode_jurusan' => 'PMN', 'nama_jurusan' => 'Pemasaran'],
            ['kode_jurusan' => 'MPLB', 'nama_jurusan' => 'Manajemen Perkantoran dan Layanan Bisnis'],
            ['kode_jurusan' => 'HTL', 'nama_jurusan' => 'Perhotelan'],
            ['kode_jurusan' => 'KLN', 'nama_jurusan' => 'Kuliner'],
        ];

        $jurusans = [];
        foreach ($jurusansData as $item) {
            $jurusans[$item['kode_jurusan']] = Jurusan::create($item);
        }

        // 2. Rayon Khas SMK Wikrama Bogor
        $rayonsData = [
            ['nama_rayon' => 'Cicurug 1', 'pembimbing_rayon' => 'Deden Maulana, S.Pd.'],
            ['nama_rayon' => 'Cicurug 2', 'pembimbing_rayon' => 'Rina Marlina, S.Pd.'],
            ['nama_rayon' => 'Tajur 1', 'pembimbing_rayon' => 'Hendra Wijaya, S.Kom.'],
            ['nama_rayon' => 'Tajur 2', 'pembimbing_rayon' => 'Siti Aminah, M.Pd.'],
            ['nama_rayon' => 'Wikrama 1', 'pembimbing_rayon' => 'Budi Santoso, S.T.'],
            ['nama_rayon' => 'Wikrama 3', 'pembimbing_rayon' => 'Dewi Lestari, S.Pd.'],
        ];

        $rayons = [];
        foreach ($rayonsData as $item) {
            $rayons[$item['nama_rayon']] = Rayon::create($item);
        }

        // 3. Mata Pelajaran
        $mapelsData = [
            ['kode_mapel' => 'PWB-01', 'nama_mapel' => 'Pemrograman Web & Perangkat Bergerak', 'kkm' => 78],
            ['kode_mapel' => 'BSD-02', 'nama_mapel' => 'Basis Data', 'kkm' => 76],
            ['kode_mapel' => 'INF-03', 'nama_mapel' => 'Informatika', 'kkm' => 75],
            ['kode_mapel' => 'MTK-04', 'nama_mapel' => 'Matematika', 'kkm' => 75],
            ['kode_mapel' => 'BIN-05', 'nama_mapel' => 'Bahasa Indonesia', 'kkm' => 75],
            ['kode_mapel' => 'BIG-06', 'nama_mapel' => 'Bahasa Inggris', 'kkm' => 75],
            ['kode_mapel' => 'PAI-07', 'nama_mapel' => 'Pendidikan Agama & Budi Pekerti', 'kkm' => 78],
        ];

        $mapels = [];
        foreach ($mapelsData as $item) {
            $mapels[$item['kode_mapel']] = Mapel::create($item);
        }

        // 4. Akun Admin
        User::create([
            'name' => 'Administrator SIMAK',
            'email' => 'admin@smkwikrama.sch.id',
            'password' => $password,
            'role' => 'admin',
            'nis_nip' => 'ADM-2026001',
        ]);

        // 5. Akun Guru
        $guru1 = User::create([
            'name' => 'Arif Rahman, S.Kom.',
            'email' => 'guru@smkwikrama.sch.id',
            'password' => $password,
            'role' => 'guru',
            'nis_nip' => '198904122015031001',
        ]);

        $guru2 = User::create([
            'name' => 'Nurlaela Sari, M.Pd.',
            'email' => 'nurlaela@smkwikrama.sch.id',
            'password' => $password,
            'role' => 'guru',
            'nis_nip' => '199107232017082002',
        ]);

        $guru3 = User::create([
            'name' => 'Rizky Pratama, S.T.',
            'email' => 'rizky@smkwikrama.sch.id',
            'password' => $password,
            'role' => 'guru',
            'nis_nip' => '199302152019031003',
        ]);

        // 6. Data siswa dari daftar yang diberikan
        $this->call(SiswaSeeder::class);
        $siswas = Siswa::query()->get()->keyBy('nis');

        // 7. Contoh Nilai Realistis (mencakup status Tuntas dan Belum Tuntas/Remedial)
        $nilaiEntries = [
            ['12611587', 'PWB-01', $guru1->id, 90, 86, 92],
            ['12611587', 'MTK-04', $guru2->id, 68, 70, 72],
            ['12511368', 'PWB-01', $guru1->id, 92, 90, 94],
            ['12511368', 'BIN-05', $guru2->id, 90, 88, 91],
            ['12511326', 'PWB-01', $guru1->id, 72, 74, 76],
            ['12511326', 'MTK-04', $guru2->id, 76, 74, 78],
            ['12611439', 'BSD-02', $guru1->id, 82, 78, 84],
            ['12611492', 'PWB-01', $guru1->id, 82, 80, 84],
            ['12611492', 'BSD-02', $guru1->id, 70, 72, 74],
            ['12611527', 'PWB-01', $guru1->id, 91, 88, 92],
            ['12510972', 'INF-03', $guru3->id, 85, 82, 86],
            ['12611789', 'INF-03', $guru3->id, 90, 88, 92],
            ['12511040', 'INF-03', $guru3->id, 65, 70, 68],
            ['12511173', 'BIN-05', $guru2->id, 88, 86, 90],
            ['12611808', 'BIG-06', $guru2->id, 84, 80, 82],
            ['12611813', 'PAI-07', $guru2->id, 90, 88, 92],
        ];

        foreach ($nilaiEntries as [$nis, $kodeMapel, $guruId, $tugas, $uts, $uas]) {
            $mapel = $mapels[$kodeMapel];
            $nilaiAkhir = Nilai::hitungNilaiAkhir($tugas, $uts, $uas);
            $keterangan = Nilai::tentukanKeterangan($nilaiAkhir, $mapel->kkm);

            Nilai::create([
                'siswa_id' => $siswas[$nis]->id,
                'mapel_id' => $mapel->id,
                'guru_id' => $guruId,
                'nilai_tugas' => $tugas,
                'nilai_uts' => $uts,
                'nilai_uas' => $uas,
                'nilai_akhir' => $nilaiAkhir,
                'keterangan' => $keterangan,
            ]);
        }

        // 8. Contoh Jadwal Pelajaran
        $jadwalsData = [
            ['PWB-01', $guru1->id, 'PPLG', 'PPLG XI-1', 'Senin', '07:00', '09:30', 'Lab PPLG 1'],
            ['BSD-02', $guru1->id, 'PPLG', 'PPLG XI-1', 'Selasa', '07:00', '09:30', 'Lab PPLG 2'],
            ['MTK-04', $guru2->id, 'PPLG', 'PPLG XI-1', 'Rabu', '09:45', '11:45', 'Ruang 204'],
            ['BIN-05', $guru2->id, 'PPLG', 'PPLG XI-1', 'Kamis', '07:00', '08:30', 'Ruang 204'],
            ['BIG-06', $guru2->id, 'PPLG', 'PPLG XI-1', 'Jumat', '07:30', '09:00', 'Ruang 201'],
            ['PWB-01', $guru1->id, 'PPLG', 'PPLG XI-2', 'Senin', '09:45', '12:15', 'Lab PPLG 1'],
            ['INF-03', $guru3->id, 'TJKT', 'TJKT XI-1', 'Selasa', '09:45', '12:15', 'Lab Jaringan 1'],
            ['BIN-05', $guru2->id, 'DKV', 'DKV XI-1', 'Rabu', '07:00', '09:00', 'Studio DKV'],
        ];

        foreach ($jadwalsData as [$kodeMapel, $guruId, $kodeJurusan, $rombel, $hari, $mulai, $selesai, $ruangan]) {
            Jadwal::create([
                'mapel_id' => $mapels[$kodeMapel]->id,
                'guru_id' => $guruId,
                'jurusan_id' => $jurusans[$kodeJurusan]->id,
                'rombel' => $rombel,
                'hari' => $hari,
                'jam_mulai' => $mulai,
                'jam_selesai' => $selesai,
                'ruangan' => $ruangan,
            ]);
        }
    }
}
