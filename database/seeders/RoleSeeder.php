<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $roles = [
            ['name' => 'admin', 'display_name' => 'Administrator', 'description' => 'Admin sistem'],
            ['name' => 'siswa', 'display_name' => 'Siswa', 'description' => 'Siswa sekolah'],
            ['name' => 'guru', 'display_name' => 'Guru', 'description' => 'Guru/Wali Kelas'],
            ['name' => 'kesiswaan', 'display_name' => 'Kesiswaan', 'description' => 'Bagian Kesiswaan'],
        ];

        foreach ($roles as $role) {
            Role::firstOrCreate(['name' => $role['name']], $role);
        }
    }
}
