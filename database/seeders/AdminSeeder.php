<?php

namespace Database\Seeders;

use App\Models\Admin;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Admin::updateOrCreate(
            ['username'=>'library@godawari.edu.np'],
            [
                'name' => 'Library Admin',
                'password'=>bcrypt('Library@admin@!'),
                'role' => 'admin',
                'is_active' => true,
            ]
        );

        Admin::updateOrCreate(
            ['username' => 'sadanand@ioepc.edu.np'],
            [
                'name' => 'Sadanand Paneru',
                'password' => bcrypt('S@ddy9843521965@!'),
                'role' => 'super_admin',
                'is_active' => true,
            ]
        );
    }
}
