<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Rombel;
use App\Models\Guru;
use App\Models\Siswa;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SchoolDataSeeder extends Seeder
{
    public function run(): void
    {
        // Get roles
        $adminRole = Role::where('name', 'admin')->first();
        $guruRole = Role::where('name', 'guru')->first();
        $siswaRole = Role::where('name', 'siswa')->first();
        $kesiswaaRole = Role::where('name', 'kesiswaan')->first();

        // Create Admin User
        $adminUser = User::create([
            'name' => 'Administrator',
            'email' => 'admin@sekolah.local',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role_id' => $adminRole->id,
            'status' => 'active',
        ]);

        // Create Kesiswaan User
        $kesiswaaUser = User::create([
            'name' => 'Bagian Kesiswaan',
            'email' => 'kesiswaan@sekolah.local',
            'username' => 'kesiswaan',
            'password' => Hash::make('kesiswaan123'),
            'role_id' => $kesiswaaRole->id,
            'status' => 'active',
        ]);

        // Create Master Data
        $jurusanTKJ = Jurusan::create([
            'nama' => 'Teknik Komputer dan Jaringan',
            'kode' => 'TKJ',
        ]);

        $jurusanRPL = Jurusan::create([
            'nama' => 'Rekayasa Perangkat Lunak',
            'kode' => 'RPL',
        ]);

        $kelasX = Kelas::create([
            'nama' => 'Kelas X',
            'tingkat' => 'X',
        ]);

        $kelasXI = Kelas::create([
            'nama' => 'Kelas XI',
            'tingkat' => 'XI',
        ]);

        $kelasXII = Kelas::create([
            'nama' => 'Kelas XII',
            'tingkat' => 'XII',
        ]);

        // Create Guru (Wali Kelas)
        $guruUser1 = User::create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@sekolah.local',
            'username' => 'budi_santoso',
            'password' => Hash::make('guru123'),
            'role_id' => $guruRole->id,
            'status' => 'active',
        ]);

        $guru1 = Guru::create([
            'user_id' => $guruUser1->id,
            'nip' => '19700101199203001',
            'nama_lengkap' => 'Budi Santoso, S.Kom',
            'nomor_telepon' => '081234567890',
            'is_wali_kelas' => true,
        ]);

        $guruUser2 = User::create([
            'name' => 'Siti Nurhaliza',
            'email' => 'siti.nurhaliza@sekolah.local',
            'username' => 'siti_nurhaliza',
            'password' => Hash::make('guru123'),
            'role_id' => $guruRole->id,
            'status' => 'active',
        ]);

        $guru2 = Guru::create([
            'user_id' => $guruUser2->id,
            'nip' => '19800215200512002',
            'nama_lengkap' => 'Siti Nurhaliza, S.Pd',
            'nomor_telepon' => '082345678901',
            'is_wali_kelas' => true,
        ]);

        // Create Rombel
        $rombelXTKJA = Rombel::create([
            'nama' => 'X TKJ A',
            'kode' => 'X-TKJ-A',
            'kelas_id' => $kelasX->id,
            'jurusan_id' => $jurusanTKJ->id,
            'wali_kelas_guru_id' => $guru1->id,
        ]);

        $rombelXIRPLA = Rombel::create([
            'nama' => 'XI RPL A',
            'kode' => 'XI-RPL-A',
            'kelas_id' => $kelasXI->id,
            'jurusan_id' => $jurusanRPL->id,
            'wali_kelas_guru_id' => $guru2->id,
        ]);

        // Update guru with rombel
        $guru1->update(['wali_kelas_rombel_id' => $rombelXTKJA->id]);
        $guru2->update(['wali_kelas_rombel_id' => $rombelXIRPLA->id]);

        // Create Siswa
        $siswaUser1 = User::create([
            'name' => 'Ahmad Rijal',
            'email' => 'ahmad.rijal@siswa.local',
            'username' => 'ahmad_rijal',
            'password' => Hash::make('siswa123'),
            'role_id' => $siswaRole->id,
            'status' => 'active',
        ]);

        Siswa::create([
            'user_id' => $siswaUser1->id,
            'nis' => '2024001',
            'nama_lengkap' => 'Ahmad Rijal Mubarok',
            'nomor_telepon' => '081111111111',
            'nama_ortu' => 'Bapak Ahmad Rizki',
            'kontak_ortu' => '081111111112',
            'kelas_id' => $kelasX->id,
            'jurusan_id' => $jurusanTKJ->id,
            'rombel_id' => $rombelXTKJA->id,
        ]);

        $siswaUser2 = User::create([
            'name' => 'Putri Ayu',
            'email' => 'putri.ayu@siswa.local',
            'username' => 'putri_ayu',
            'password' => Hash::make('siswa123'),
            'role_id' => $siswaRole->id,
            'status' => 'active',
        ]);

        Siswa::create([
            'user_id' => $siswaUser2->id,
            'nis' => '2024002',
            'nama_lengkap' => 'Putri Ayu Lestari',
            'nomor_telepon' => '082222222222',
            'nama_ortu' => 'Ibu Siti Ayu',
            'kontak_ortu' => '082222222223',
            'kelas_id' => $kelasX->id,
            'jurusan_id' => $jurusanTKJ->id,
            'rombel_id' => $rombelXTKJA->id,
        ]);

        $siswaUser3 = User::create([
            'name' => 'Rina Safitri',
            'email' => 'rina.safitri@siswa.local',
            'username' => 'rina_safitri',
            'password' => Hash::make('siswa123'),
            'role_id' => $siswaRole->id,
            'status' => 'active',
        ]);

        Siswa::create([
            'user_id' => $siswaUser3->id,
            'nis' => '2023001',
            'nama_lengkap' => 'Rina Safitri Kusuma',
            'nomor_telepon' => '083333333333',
            'nama_ortu' => 'Bapak Kusuma Wijaya',
            'kontak_ortu' => '083333333334',
            'kelas_id' => $kelasXI->id,
            'jurusan_id' => $jurusanRPL->id,
            'rombel_id' => $rombelXIRPLA->id,
        ]);
    }
}
