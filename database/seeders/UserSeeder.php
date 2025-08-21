<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Siswa;
use App\Models\Guru;
use App\Models\Mapel;
use App\Models\Nilai;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        $admin = User::create([
            'name' => 'Administrator',
            'email' => 'admin@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Guru
        $guru1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        $guru2 = User::create([
            'name' => 'Siti Rahayu',
            'email' => 'siti@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        $guru3 = User::create([
            'name' => 'Ahmad Wijaya',
            'email' => 'ahmad@sekolah.com',
            'password' => Hash::make('password'),
            'role' => 'guru',
        ]);

        // Data Guru
        Guru::create([
            'user_id' => $guru1->id,
            'nip' => '198503152010012001',
            'nama' => $guru1->name,
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Guru No. 1, Jakarta',
            'no_hp' => '081234567890',
        ]);

        Guru::create([
            'user_id' => $guru2->id,
            'nip' => '198604162010012002',
            'nama' => $guru2->name,
            'jenis_kelamin' => 'P',
            'alamat' => 'Jl. Guru No. 2, Bandung',
            'no_hp' => '081234567891',
        ]);

        Guru::create([
            'user_id' => $guru3->id,
            'nip' => '198705172010012003',
            'nama' => $guru3->name,
            'jenis_kelamin' => 'L',
            'alamat' => 'Jl. Guru No. 3, Surabaya',
            'no_hp' => '081234567892',
        ]);

        // Siswa
        $siswa1 = User::create([
            'name' => 'Andi Pratama',
            'email' => 'andi@siswa.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        $siswa2 = User::create([
            'name' => 'Rina Sari',
            'email' => 'rina@siswa.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        $siswa3 = User::create([
            'name' => 'Dian Permata',
            'email' => 'dian@siswa.com',
            'password' => Hash::make('password'),
            'role' => 'siswa',
        ]);

        // Data Siswa
        Siswa::create([
            'nis' => '2024001',
            'user_id' => $siswa1->id,
            'nama' => $siswa1->name,
            'kelas' => 'XII RPL',
            'alamat' => 'Jl. Merdeka No. 123, Jakarta',
        ]);

        Siswa::create([
            'nis' => '2024002',
            'user_id' => $siswa2->id,
            'nama' => $siswa2->name,
            'kelas' => 'XII RPL',
            'alamat' => 'Jl. Pahlawan No. 456, Bandung',
        ]);

        Siswa::create([
            'nis' => '2024003',
            'user_id' => $siswa3->id,
            'nama' => $siswa3->name,
            'kelas' => 'XII RPL',
            'alamat' => 'Jl. Diponegoro No. 789, Surabaya',
        ]);

        // Mata Pelajaran
        Mapel::create(['nama_mapel' => 'Pemrograman Web', 'guru_id' => $guru1->id]);
        Mapel::create(['nama_mapel' => 'Basis Data', 'guru_id' => $guru2->id]);
        Mapel::create(['nama_mapel' => 'Sistem Operasi', 'guru_id' => $guru3->id]);
        Mapel::create(['nama_mapel' => 'Matematika', 'guru_id' => $guru1->id]);

        // Sample Nilai
        $nilaiData = [
            [1, 1, 85], [1, 2, 90], [1, 3, 78], [1, 4, 82], // Andi
            [2, 1, 92], [2, 2, 88], [2, 3, 85], [2, 4, 90], // Rina
            [3, 1, 80], [3, 2, 85], [3, 3, 88], [3, 4, 86], // Dian
        ];

        foreach ($nilaiData as [$siswa_id, $mapel_id, $nilai]) {
            Nilai::create([
                'siswa_id' => $siswa_id,
                'mapel_id' => $mapel_id,
                'nilai' => $nilai,
            ]);
        }

        echo "\n✓ Seeder berhasil!";
        echo "\n✓ Admin: admin@sekolah.com (password: password)";
        echo "\n✓ Guru: budi@sekolah.com, siti@sekolah.com, ahmad@sekolah.com (password: password)";
        echo "\n✓ Siswa: andi@siswa.com, rina@siswa.com, dian@siswa.com (password: password)\n";
    }
}
