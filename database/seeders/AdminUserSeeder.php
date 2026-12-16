<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = new User();
        $admin->email = 'admin@admin.com';
        $admin->name = 'Admin';
        $admin->role = 1;
        $admin->password = 'Aqu@Adm1n!';
        $admin->save();
    }
}
