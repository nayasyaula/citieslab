<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserSeeder extends Seeder
{
    public function run()
    {
        $users = [
            // Super Admin
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@citieslab.com',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Admin Users
            [
                'name' => 'CITIESLAB Admin',
                'email' => 'admin@citieslab.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'System Admin',
                'email' => 'system@citieslab.com',
                'password' => Hash::make('system123'),
                'role' => 'admin',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Editor Users
            [
                'name' => 'Content Editor',
                'email' => 'editor@citieslab.com',
                'password' => Hash::make('editor123'),
                'role' => 'editor',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Senior Editor',
                'email' => 'senior.editor@citieslab.com',
                'password' => Hash::make('senior123'),
                'role' => 'editor',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Author Users
            [
                'name' => 'Research Author',
                'email' => 'author@citieslab.com',
                'password' => Hash::make('author123'),
                'role' => 'author',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Guest Author',
                'email' => 'guest.author@citieslab.com',
                'password' => Hash::make('guest123'),
                'role' => 'author',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Academic Writer',
                'email' => 'academic@citieslab.com',
                'password' => Hash::make('academic123'),
                'role' => 'author',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Regular Users
            [
                'name' => 'Regular User',
                'email' => 'user@citieslab.com',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Subscriber',
                'email' => 'subscriber@citieslab.com',
                'password' => Hash::make('subscriber123'),
                'role' => 'user',
                'is_active' => true,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
            // Inactive Users for testing
            [
                'name' => 'Inactive User',
                'email' => 'inactive@citieslab.com',
                'password' => Hash::make('inactive123'),
                'role' => 'user',
                'is_active' => false,
                'email_verified_at' => now(),
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ];

        // Clear existing users (except if you want to keep them)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('users')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // Insert users
        DB::table('users')->insert($users);

        // Display success message with login details
        $this->command->info('======================================================');
        $this->command->info('🚀 USERS SEEDED SUCCESSFULLY!');
        $this->command->info('======================================================');
        $this->command->info('Total Users Created: ' . count($users));
        $this->command->info('------------------------------------------------------');
        
        // Display login details for each role
        $this->displayLoginDetails('super_admin', 'Super Admin');
        $this->displayLoginDetails('admin', 'Admin');
        $this->displayLoginDetails('editor', 'Editor');
        $this->displayLoginDetails('author', 'Author');
        $this->displayLoginDetails('user', 'Regular User');
        
        $this->command->info('======================================================');
        $this->command->info('📱 Login URL: ' . url('/login'));
        $this->command->info('👉 Admin Panel: ' . url('/admin/dashboard'));
        $this->command->info('======================================================');
    }

    /**
     * Display login details for specific role
     */
    private function displayLoginDetails($role, $roleName)
    {
        $users = DB::table('users')->where('role', $role)->where('is_active', true)->get();
        
        if ($users->count() > 0) {
            $this->command->info("👥 {$roleName} Users ({$users->count()}):");
            foreach ($users as $user) {
                $this->command->info("   📧 {$user->email} | 🔑 password: {$this->getPasswordHint($user->email)}");
            }
            $this->command->info('');
        }
    }

    /**
     * Get password hint based on email
     */
    private function getPasswordHint($email)
    {
        $passwordMap = [
            'superadmin@citieslab.com' => 'password123',
            'admin@citieslab.com' => 'admin123',
            'system@citieslab.com' => 'system123',
            'editor@citieslab.com' => 'editor123',
            'senior.editor@citieslab.com' => 'senior123',
            'author@citieslab.com' => 'author123',
            'guest.author@citieslab.com' => 'guest123',
            'academic@citieslab.com' => 'academic123',
            'user@citieslab.com' => 'user123',
            'subscriber@citieslab.com' => 'subscriber123',
            'inactive@citieslab.com' => 'inactive123',
        ];

        return $passwordMap[$email] ?? 'password';
    }
}