<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Run seeders in order
        $this->call('RoleSeeder');
        $this->call('PermissionSeeder');
        $this->call('SuperAdminSeeder');
        
        // Additional seeders can be added here
        // $this->call('SettingsSeeder');
        // $this->call('CategorySeeder');
        // $this->call('FaqSeeder');
        
        echo "\n✅ Database seeding completed successfully!\n";
        echo "===========================================\n";
        echo "Super Admin Credentials:\n";
        echo "Email: admin@example.com\n";
        echo "Password: Admin@123456\n";
        echo "===========================================\n";
    }
}