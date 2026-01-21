<?php

namespace Database\Seeders;

use App\Models\School;
use App\Models\Jurusan;
use App\Models\Kelas;
use App\Models\Rombel;
use App\Models\User;
use App\Models\Guru;
use App\Models\Siswa;
use App\Models\Pengaduan;
use App\Models\PengaduanResponse;
use App\Models\AuditLog;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        // Create School
        $school = School::create([
            'name' => 'SMA Negeri 1 Jakarta',
            'npsn' => '20106001',
            'address' => 'Jl. Salemba Raya No. 66, Jakarta 10440',
            'phone' => '(021) 3902816',
            'email' => 'sman1jakarta@sch.id',
            'principal' => 'Drs. Bambang Sutrisno, M.Pd.',
        ]);

        // Create Jurusans
        $ipaJurusan = Jurusan::create([
            'school_id' => $school->id,
            'name' => 'IPA',
        ]);

        $ipsJurusan = Jurusan::create([
            'school_id' => $school->id,
            'name' => 'IPS',
        ]);

        // Create Kelas
        $kelas10 = Kelas::create([
            'jurusan_id' => $ipaJurusan->id,
            'name' => '10',
        ]);

        $kelas11 = Kelas::create([
            'jurusan_id' => $ipaJurusan->id,
            'name' => '11',
        ]);

        $kelas12 = Kelas::create([
            'jurusan_id' => $ipaJurusan->id,
            'name' => '12',
        ]);

        // Create Users
        $adminUser = User::create([
            'name' => 'Admin School',
            'email' => 'admin@sman1.local',
            'username' => 'admin',
            'password' => Hash::make('password'),
            'role_id' => 1, // admin
            'status' => 'active',
        ]);

        // Create Gurus (Teachers/Wali Kelas)
        $guru1User = User::create([
            'name' => 'Ibu Siti Nurhaliza',
            'email' => 'siti@sman1.local',
            'username' => 'guru1',
            'password' => Hash::make('password'),
            'role_id' => 3, // guru
            'status' => 'active',
        ]);

        $guru1 = Guru::create([
            'user_id' => $guru1User->id,
            'nip' => '1960512199101001',
            'bidang' => 'Biologi',
        ]);

        $guru2User = User::create([
            'name' => 'Pak Bambang Irawan',
            'email' => 'bambang@sman1.local',
            'username' => 'guru2',
            'password' => Hash::make('password'),
            'role_id' => 3, // guru
            'status' => 'active',
        ]);

        $guru2 = Guru::create([
            'user_id' => $guru2User->id,
            'nip' => '1965071198201002',
            'bidang' => 'Matematika',
        ]);

        $guru3User = User::create([
            'name' => 'Ibu Ratnasari Wijaya',
            'email' => 'ratna@sman1.local',
            'username' => 'guru3',
            'password' => Hash::make('password'),
            'role_id' => 3, // guru
            'status' => 'active',
        ]);

        $guru3 = Guru::create([
            'user_id' => $guru3User->id,
            'nip' => '1970031199301003',
            'bidang' => 'Bahasa Indonesia',
        ]);

        // Create Kesiswaan User
        $kesiswaaUser = User::create([
            'name' => 'Pak Suryanto, S.Pd.',
            'email' => 'kesiswaan@sman1.local',
            'username' => 'kesiswaan',
            'password' => Hash::make('password'),
            'role_id' => 4, // kesiswaan
            'status' => 'active',
        ]);

        // Create Rombels
        $rombel10A = Rombel::create([
            'kelas_id' => $kelas10->id,
            'guru_id' => $guru1User->id,
            'name' => '10-A',
        ]);

        $rombel10B = Rombel::create([
            'kelas_id' => $kelas10->id,
            'guru_id' => $guru2User->id,
            'name' => '10-B',
        ]);

        $rombel11A = Rombel::create([
            'kelas_id' => $kelas11->id,
            'guru_id' => $guru3User->id,
            'name' => '11-A',
        ]);

        // Create Siswa (Students)
        $siswaUsers = [];
        $siswas = [];

        $students = [
            ['name' => 'Andi Pratama', 'nis' => '2024001', 'rombel' => $rombel10A],
            ['name' => 'Budi Santoso', 'nis' => '2024002', 'rombel' => $rombel10A],
            ['name' => 'Citra Dewi', 'nis' => '2024003', 'rombel' => $rombel10A],
            ['name' => 'Dina Suryanto', 'nis' => '2024004', 'rombel' => $rombel10A],
            ['name' => 'Eka Pertiwi', 'nis' => '2024005', 'rombel' => $rombel10A],
            ['name' => 'Fajar Rahman', 'nis' => '2024006', 'rombel' => $rombel10B],
            ['name' => 'Gina Lestari', 'nis' => '2024007', 'rombel' => $rombel10B],
            ['name' => 'Hendra Kusuma', 'nis' => '2024008', 'rombel' => $rombel10B],
            ['name' => 'Ira Kusuma', 'nis' => '2024009', 'rombel' => $rombel11A],
            ['name' => 'Joko Widodo', 'nis' => '2024010', 'rombel' => $rombel11A],
        ];

        foreach ($students as $index => $student) {
            $user = User::create([
                'name' => $student['name'],
                'email' => 'siswa' . ($index + 1) . '@sman1.local',
                'username' => 'siswa' . ($index + 1),
                'password' => Hash::make('password'),
                'role_id' => 2, // siswa
                'status' => 'active',
            ]);

            $siswa = Siswa::create([
                'user_id' => $user->id,
                'rombel_id' => $student['rombel']->id,
                'nis' => $student['nis'],
                'full_name' => $student['name'],
                'birth_date' => '2008-' . str_pad(rand(1, 12), 2, '0', STR_PAD_LEFT) . '-' . str_pad(rand(1, 28), 2, '0', STR_PAD_LEFT),
            ]);

            $siswaUsers[$index] = $user;
            $siswas[$index] = $siswa;
        }

        // Create Sample Pengaduans (Complaints)
        $pengaduan1 = Pengaduan::create([
            'user_id' => $siswaUsers[1]->id,
            'target_user_id' => $siswaUsers[0]->id,
            'title' => 'Bullying Verbal oleh Andi Pratama',
            'description' => 'Andi sering menghina saya karena prestasi akademik saya yang kurang baik. Setiap hari saat istirahat, dia menyuruh teman-temannya untuk mentertawai saya.',
            'type' => 'bullying',
            'status' => 'menunggu',
        ]);

        $pengaduan2 = Pengaduan::create([
            'user_id' => $siswaUsers[3]->id,
            'target_user_id' => $siswaUsers[5]->id,
            'title' => 'Pengucilan dalam Kelompok Belajar',
            'description' => 'Ketika saya diminta untuk bergabung dengan kelompok Fajar, dia menolak dan mengatakan bahwa saya tidak bisa membantu kelompoknya.',
            'type' => 'pengucilan',
            'status' => 'disetujui_walikelas',
            'approved_by' => $guru1User->id,
            'approved_at' => now(),
            'approval_notes' => 'Pengaduan sudah dikonfirmasi dengan siswa yang bersangkutan. Perilaku ini perlu ditindaklanjuti.',
        ]);

        $pengaduan3 = Pengaduan::create([
            'user_id' => $siswaUsers[7]->id,
            'title' => 'Pelecehan Seksual di Area Sekolah',
            'description' => 'Ada senior yang sering menyentuh bahu saya secara tidak pantas di toilet sekolah.',
            'type' => 'pelecehan',
            'status' => 'ditindak_kesiswaan',
            'approved_by' => $guru2User->id,
            'approved_at' => now()->subDays(5),
            'approval_notes' => 'Perlu penanganan segera oleh pihak kesiswaan.',
            'handled_by' => $kesiswaaUser->id,
            'handled_at' => now()->subDays(2),
        ]);

        $pengaduan4 = Pengaduan::create([
            'user_id' => $siswaUsers[8]->id,
            'title' => 'Kekerasan Fisik saat Olahraga',
            'description' => 'Saat pelajaran olahraga, saya ditabrak dengan keras oleh teman satu rombel. Saya mencurigai ini disengaja karena ada masalah pribadi dengan dia.',
            'type' => 'kekerasan',
            'status' => 'selesai',
            'approved_by' => $guru3User->id,
            'approved_at' => now()->subDays(10),
            'approval_notes' => 'Sudah dikonfirmasi dengan siswa lain.',
            'handled_by' => $kesiswaaUser->id,
            'handled_at' => now()->subDays(5),
        ]);

        // Create Responses (Chat)
        PengaduanResponse::create([
            'pengaduan_id' => $pengaduan3->id,
            'user_id' => $guru2User->id,
            'message' => 'Terima kasih telah melaporkan kejadian ini. Saya sudah menginvestigasi dan akan memberikan tindakan tegas kepada siswa yang bersalah.',
        ]);

        PengaduanResponse::create([
            'pengaduan_id' => $pengaduan3->id,
            'user_id' => $kesiswaaUser->id,
            'message' => 'Kami telah mengambil tindakan disiplin terhadap siswa yang bersalah. Orang tua siswa telah dihubungi dan akan ada sesi konseling.',
        ]);

        PengaduanResponse::create([
            'pengaduan_id' => $pengaduan2->id,
            'user_id' => $guru1User->id,
            'message' => 'Saya telah berbicara dengan Fajar tentang hal ini. Dia berjanji untuk lebih inklusif dalam kelompoknya.',
        ]);

        PengaduanResponse::create([
            'pengaduan_id' => $pengaduan4->id,
            'user_id' => $guru3User->id,
            'message' => 'Kejadian ini sudah dibicarakan dengan kedua siswa. Saya minta mereka untuk saling meminta maaf.',
        ]);

        PengaduanResponse::create([
            'pengaduan_id' => $pengaduan4->id,
            'user_id' => $kesiswaaUser->id,
            'message' => 'Kasus ini sudah selesai. Kedua siswa telah melakukan sesi mediasi dan bersepakat untuk tidak mengulangi perilaku ini.',
        ]);

        // Create Audit Logs
        AuditLog::create([
            'user_id' => $adminUser->id,
            'action' => 'created',
            'model_type' => 'School',
            'model_id' => $school->id,
            'new_values' => json_encode(['name' => 'SMA Negeri 1 Jakarta']),
            'ip_address' => '127.0.0.1',
        ]);

        AuditLog::create([
            'user_id' => $guru1User->id,
            'action' => 'approved',
            'model_type' => 'Pengaduan',
            'model_id' => $pengaduan2->id,
            'old_values' => json_encode(['status' => 'menunggu']),
            'new_values' => json_encode(['status' => 'disetujui_walikelas']),
            'ip_address' => '127.0.0.1',
        ]);

        AuditLog::create([
            'user_id' => $kesiswaaUser->id,
            'action' => 'handled',
            'model_type' => 'Pengaduan',
            'model_id' => $pengaduan3->id,
            'old_values' => json_encode(['status' => 'disetujui_walikelas']),
            'new_values' => json_encode(['status' => 'ditindak_kesiswaan', 'handled_by' => $kesiswaaUser->id]),
            'ip_address' => '127.0.0.1',
        ]);
    }
}
