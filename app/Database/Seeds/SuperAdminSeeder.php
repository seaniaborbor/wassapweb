<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class SuperAdminSeeder extends Seeder
{
    public function run()
    {
        // Get Super Admin role
        $role = $this->db->table('roles')
            ->where('name', 'Super Admin')
            ->get()
            ->getRow();

        if (!$role) {
            return;
        }

        // Check if user exists
        $user = $this->db->table('users')
            ->where('email', 'admin@example.com')
            ->get()
            ->getRow();

        $userId = null;

        if (!$user) {
            // Create Super Admin user
            $userData = [
                'first_name' => 'Super',
                'last_name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => password_hash('Admin@123456', PASSWORD_DEFAULT),
                'status' => 'active',
                'email_verified_at' => date('Y-m-d H:i:s'),
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
            ];

            $this->db->table('users')->insert($userData);
            $userId = $this->db->insertID();
        } else {
            $userId = $user->id;
        }

        // Assign Super Admin role to user
        if ($userId) {
            $exists = $this->db->table('user_roles')
                ->where('user_id', $userId)
                ->where('role_id', $role->id)
                ->get()
                ->getRow();

            if (!$exists) {
                $this->db->table('user_roles')->insert([
                    'user_id' => $userId,
                    'role_id' => $role->id,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // Assign all permissions to Super Admin role
        $permissions = $this->db->table('permissions')
            ->get()
            ->getResult();

        foreach ($permissions as $permission) {
            $exists = $this->db->table('role_permissions')
                ->where('role_id', $role->id)
                ->where('permission_id', $permission->id)
                ->get()
                ->getRow();

            if (!$exists) {
                $this->db->table('role_permissions')->insert([
                    'role_id' => $role->id,
                    'permission_id' => $permission->id,
                    'created_at' => date('Y-m-d H:i:s'),
                ]);
            }
        }

        // Log output
        echo "Super Admin created successfully!\n";
        echo "Email: admin@example.com\n";
        echo "Password: Admin@123456\n";
    }
}