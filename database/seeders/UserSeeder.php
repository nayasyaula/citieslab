<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run()
    {
        DB::table('users')->insert([
            'name' => 'CITIESLAB Admin',
            'email' => 'admin@citieslab.com',
            'password' => Hash::make('admin123'),
            'role' => 'admin',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->command->info('=========================================');
        $this->command->info('🚀 ADMIN USER CREATED SUCCESSFULLY!');
        $this->command->info('=========================================');
        $this->command->info('📧 Email: admin@citieslab.com');
        $this->command->info('🔑 Password: admin123');
        $this->command->info('👉 Login URL: /login');
        $this->command->info('=========================================');
    }
}