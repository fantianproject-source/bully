<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Create Roles
        $adminRole = Role::create([
            'name' => 'admin',
            'display_name' => 'Administrator',
            'description' => 'Full access to system',
        ]);

        $siswaRole = Role::create([
            'name' => 'siswa',
            'display_name' => 'Siswa',
            'description' => 'Siswa dapat membuat pengaduan',
        ]);

        $guruRole = Role::create([
            'name' => 'guru',
            'display_name' => 'Guru',
            'description' => 'Guru dapat melihat dan mengelola pengaduan',
        ]);

        $kesiswaaRole = Role::create([
            'name' => 'kesiswaan',
            'display_name' => 'Kesiswaan/BK',
            'description' => 'Menangani pengaduan yang sudah disetujui wali kelas',
        ]);

        // Create Permissions
        $permissions = [
            // Pengaduan
            ['name' => 'create_pengaduan', 'display_name' => 'Buat Pengaduan'],
            ['name' => 'view_own_pengaduan', 'display_name' => 'Lihat Pengaduan Milik Sendiri'],
            ['name' => 'view_all_pengaduan', 'display_name' => 'Lihat Semua Pengaduan'],
            ['name' => 'approve_pengaduan', 'display_name' => 'Setujui Pengaduan'],
            ['name' => 'reject_pengaduan', 'display_name' => 'Tolak Pengaduan'],
            ['name' => 'handle_pengaduan', 'display_name' => 'Tangani Pengaduan'],
            
            // Chat
            ['name' => 'view_chat', 'display_name' => 'Lihat Chat Pengaduan'],
            ['name' => 'send_chat', 'display_name' => 'Kirim Chat Pengaduan'],

            // Master Data
            ['name' => 'manage_users', 'display_name' => 'Kelola User'],
            ['name' => 'manage_guru', 'display_name' => 'Kelola Guru'],
            ['name' => 'manage_siswa', 'display_name' => 'Kelola Siswa'],
            ['name' => 'manage_kelas', 'display_name' => 'Kelola Kelas'],
            ['name' => 'manage_rombel', 'display_name' => 'Kelola Rombel'],
            ['name' => 'manage_jurusan', 'display_name' => 'Kelola Jurusan'],

            // Laporan & Audit
            ['name' => 'view_laporan', 'display_name' => 'Lihat Laporan'],
            ['name' => 'view_audit_log', 'display_name' => 'Lihat Audit Log'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        // Assign permissions to roles
        $adminPermissions = Permission::all();
        $adminRole->permissions()->sync($adminPermissions->pluck('id'));

        $siswaPermissions = Permission::whereIn('name', [
            'create_pengaduan',
            'view_own_pengaduan',
            'view_chat',
            'send_chat',
        ])->get();
        $siswaRole->permissions()->sync($siswaPermissions->pluck('id'));

        $guruPermissions = Permission::whereIn('name', [
            'view_all_pengaduan',
            'approve_pengaduan',
            'reject_pengaduan',
            'view_chat',
            'send_chat',
        ])->get();
        $guruRole->permissions()->sync($guruPermissions->pluck('id'));

        $kesiswaaPermissions = Permission::whereIn('name', [
            'view_all_pengaduan',
            'handle_pengaduan',
            'view_chat',
            'send_chat',
        ])->get();
        $kesiswaaRole->permissions()->sync($kesiswaaPermissions->pluck('id'));
    }
}
