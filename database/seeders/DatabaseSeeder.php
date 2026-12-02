<?php

namespace Database\Seeders;

use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat Data Kelas 1 - 6 MI
        for ($i = 1; $i <= 6; $i++) {
            Kelas::create([
                'nama_kelas' => "Kelas {$i}A",
                'tingkat' => $i,
            ]);
        }

        // 2. Buat Mata Pelajaran Khas MI
        $mapels = [
            ['kode_mapel' => 'QH', 'nama_mapel' => "Al-Qur'an Hadis"],
            ['kode_mapel' => 'AA', 'nama_mapel' => 'Akidah Akhlak'],
            ['kode_mapel' => 'FIK', 'nama_mapel' => 'Fikih'],
            ['kode_mapel' => 'SKI', 'nama_mapel' => 'Sejarah Kebudayaan Islam'],
            ['kode_mapel' => 'ARB', 'nama_mapel' => 'Bahasa Arab'],
            ['kode_mapel' => 'MTK', 'nama_mapel' => 'Matematika'],
            ['kode_mapel' => 'BIN', 'nama_mapel' => 'Bahasa Indonesia'],
            ['kode_mapel' => 'IPAS', 'nama_mapel' => 'IPAS'],
        ];

        foreach ($mapels as $m) {
            Mapel::create($m);
        }

        // 3. Akun Admin
        User::create([
            'name' => 'Administrator MI',
            'username' => 'admin',
            'email' => 'admin@mi.sch.id',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // 4. Akun Guru
        User::create([
            'name' => 'Ustadz Ahmad Fauzi, S.Pd.I',
            'username' => 'guru1',
            'email' => 'guru1@mi.sch.id',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        // 5. Akun Siswa Sampel (Kelas 4A)
        $kelas4 = Kelas::where('tingkat', 4)->first();
        User::create([
            'name' => 'Zaidan Al-Farizi',
            'username' => '1001', // NISN/Nomor Peserta singkat untuk anak MI
            'email' => '1001@siswa.mi.sch.id',
            'password' => Hash::make('123456'),
            'role' => 'siswa',
            'kelas_id' => $kelas4->id,
        ]);
    }
}
