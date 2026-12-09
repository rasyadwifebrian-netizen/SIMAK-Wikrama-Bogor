<?php

namespace Database\Seeders;

use App\Models\Jurusan;
use App\Models\Rayon;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class SiswaSeeder extends Seeder
{
    public function run(): void
    {
        $jurusans = Jurusan::query()->get()->keyBy('kode_jurusan');
        $rayon = Rayon::firstOrCreate(
            ['nama_rayon' => 'Cis 5'],
            ['pembimbing_rayon' => 'Belum ditentukan']
        );

        $siswasData = [
            ['12611587', 'Fahira Zaskya Salsabila', 'P', 'PMN', 'PMN X-2'],
            ['12511368', 'Siti Eliana Maulida', 'P', 'DKV', 'DKV XI-2'],
            ['12511326', 'Rasya Dwi Febriani', 'L', 'PPLG', 'PPLG XI-2'],
            ['12611439', 'Adiratna Ajeng Artanti', 'P', 'KLN', 'KLN X-2'],
            ['12611492', 'Anindita Quaneisha Irwansyah', 'P', 'DKV', 'DKV X-2'],
            ['12611527', 'Bella Rieskya Nova', 'P', 'PMN', 'PMN X-2'],
            ['12510972', 'Hafid Nur Rahman', 'L', 'TJKT', 'TJKT XI-3'],
            ['12611789', 'M Al-Ghifari Saputro', 'L', 'TJKT', 'TJKT X-2'],
            ['12511040', 'M Dendiaz Agatisna Putra', 'L', 'HTL', 'HTL XI-1'],
            ['12511173', 'M Farhan Nuriansyah', 'L', 'PPLG', 'PPLG XI-5'],
            ['12611808', 'M Fariz Haidar Komarudin', 'L', 'PPLG', 'PPLG X-3'],
            ['12611813', 'M Fatih Khairan', 'L', 'TJKT', 'TJKT X-3'],
            ['12611753', 'M Frasya Raffadila', 'L', 'PPLG', 'PPLG X-3'],
            ['12511186', 'M Ibnu Shinan', 'L', 'TJKT', 'TJKT XI-3'],
            ['12511827', 'M Khayru Ilham', 'L', 'TJKT', 'TJKT X-2'],
            ['12611828', 'M Khoiz Duaza Iskandar', 'L', 'DKV', 'DKV X-1'],
            ['12611848', 'M Ronaldo', 'L', 'TJKT', 'TJKT X-4'],
            ['12611778', 'M Yasa Abdulah', 'L', 'TJKT', 'TJKT X-4'],
            ['12511219', 'M Yusup Arba Firdaus', 'L', 'TJKT', 'TJKT XI-3'],
            ['12511053', 'M. Fiqri Aqias Al Farizi', 'L', 'PPLG', 'PPLG XI-5'],
            ['12511057', 'M.Iqbal Rafsandani', 'L', 'PPLG', 'PPLG XI-2'],
            ['12511079', 'Mochammad Fazriel Muliawan', 'L', 'PPLG', 'PPLG XI-1'],
            ['12511083', 'Mohamad Alif Rahman Hakim', 'L', 'PPLG', 'PPLG XI-4'],
            ['12511238', 'Nalfaisa Kana Haya Gunadi', 'P', 'KLN', 'KLN XI-1'],
            ['12611886', 'Naufal Perdana Putra', 'L', 'TJKT', 'TJKT X-4'],
            ['12611917', 'Calesya Azka Ananda Puteri', 'P', 'DKV', 'DKV X-2'],
            ['12511294', 'Raden Bilqis Maysa Nurgiviana', 'P', 'HTL', 'HTL XI-1'],
            ['12511299', 'Radiansyah Saripudin', 'L', 'TJKT', 'TJKT XI-2'],
            ['12511943', 'Rashya Alena Putri', 'P', 'PMN', 'PMN X-1'],
            ['12511959', 'Rival Setiadi Putra', 'L', 'DKV', 'DKV X-3'],
            ['12511369', 'Siti Eliza Alwaliah', 'P', 'PMN', 'PMN XI-1'],
            ['12511377', 'Siti Salsa Saida', 'P', 'HTL', 'HTL XI-2'],
            ['12511383', 'Sujud Syukur Wicaksana', 'L', 'DKV', 'DKV XI-1'],
            ['12612055', 'Zafira Maulida Elvindra', 'P', 'DKV', 'DKV X-3'],
        ];

        DB::transaction(function () use ($siswasData, $jurusans, $rayon): void {
            User::query()->where('role', 'siswa')->delete();

            foreach ($siswasData as [$nis, $nama, $jenisKelamin, $kodeJurusan, $rombel]) {
                $email = $nis === '12611587'
                    ? 'siswa@smkwikrama.sch.id'
                    : "{$nis}@smkwikrama.sch.id";

                $user = User::create([
                    'name' => $nama,
                    'email' => $email,
                    'password' => Hash::make('password'),
                    'role' => 'siswa',
                    'nis_nip' => $nis,
                ]);

                Siswa::create([
                    'user_id' => $user->id,
                    'nis' => $nis,
                    'nama_lengkap' => $nama,
                    'jenis_kelamin' => $jenisKelamin,
                    'jurusan_id' => $jurusans[$kodeJurusan]->id,
                    'rayon_id' => $rayon->id,
                    'rombel' => $rombel,
                ]);
            }
        });
    }
}
