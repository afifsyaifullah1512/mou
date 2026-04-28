<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Category;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Admin user
        User::firstOrCreate(
            ['email' => 'admin@mou.local'],
            [
                'name'     => 'Administrator',
                'username' => 'admin',
                'role'     => 'admin',
                'password' => Hash::make('admin123'),
            ]
        );
        // Pastikan admin selalu punya role admin
        User::where('email', 'admin@mou.local')->update(['role' => 'admin']);
        User::where('email', 'admin@mou.local')->whereNull('username')->update(['username' => 'admin']);

        // User: afif
        User::firstOrCreate(
            ['username' => 'afif'],
            [
                'name'     => 'Afif',
                'email'    => 'afif@mou.local',
                'username' => 'afif',
                'role'     => 'user',
                'password' => Hash::make('12345'),
            ]
        );

        // Default categories
        $categories = [
            ['name' => 'Kerjasama Pendidikan',    'description' => 'MOU terkait bidang pendidikan dan pelatihan'],
            ['name' => 'Kerjasama Kesehatan',      'description' => 'MOU terkait bidang kesehatan dan medis'],
            ['name' => 'Kerjasama Penelitian',     'description' => 'MOU terkait kegiatan penelitian dan pengembangan'],
            ['name' => 'Kerjasama Ekonomi',        'description' => 'MOU terkait bidang ekonomi dan bisnis'],
            ['name' => 'Kerjasama Sosial Budaya',  'description' => 'MOU terkait bidang sosial dan budaya'],
        ];

        foreach ($categories as $cat) {
            Category::firstOrCreate(['name' => $cat['name']], $cat);
        }
    }
}
