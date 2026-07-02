<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\User;
use App\Models\Bagian;
use Spatie\Permission\Models\Role;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $bagianIT = Bagian::where('kode_bagian', 'IT')->first();
        $bagianKEU = Bagian::where('kode_bagian', 'KEU')->first();
        $bagianSEK = Bagian::where('kode_bagian', 'SEK')->first();

        $superAdmin = User::create([
            'name' => 'Super Admin',
            'username' => 'superadmin',
            'email' => 'superadmin@ibp.com',
            'password' => bcrypt('password'),
            'bagian_id' => $bagianIT->id,
            'status' => 'active',
        ]);
        $superAdmin->assignRole('Super Admin');

        $admin = User::create([
            'name' => 'Admin Keuangan',
            'username' => 'admin',
            'email' => 'admin@ibp.com',
            'password' => bcrypt('password'),
            'bagian_id' => $bagianKEU->id,
            'status' => 'active',
        ]);
        $admin->assignRole('Admin');

        $user = User::create([
            'name' => 'User Sekretariat',
            'username' => 'user',
            'email' => 'user@ibp.com',
            'password' => bcrypt('password'),
            'bagian_id' => $bagianSEK->id,
            'status' => 'active',
        ]);
        $user->assignRole('User');
    }
}
