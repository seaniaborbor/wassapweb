<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run()
    {
        $data = [
            [
                'name' => 'Super Admin',
                'description' => 'Full system access with all permissions',
                'is_system' => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Admin',
                'description' => 'Administrative access with most permissions',
                'is_system' => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Editor',
                'description' => 'Content management permissions',
                'is_system' => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Member',
                'description' => 'Registered member access',
                'is_system' => true,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
            [
                'name' => 'Contributor',
                'description' => 'Can create and manage own content',
                'is_system' => false,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ],
        ];

        foreach ($data as $role) {
            // Check if role already exists
            $exists = $this->db->table('roles')
                ->where('name', $role['name'])
                ->get()
                ->getRow();

            if (!$exists) {
                $this->db->table('roles')->insert($role);
            }
        }
    }
}