<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class PermissionSeeder extends Seeder
{
    public function run()
    {
        $permissions = [
            // Dashboard
            ['name' => 'dashboard.view', 'module' => 'dashboard', 'description' => 'View dashboard'],
            
            // Users
            ['name' => 'users.view', 'module' => 'users', 'description' => 'View users'],
            ['name' => 'users.create', 'module' => 'users', 'description' => 'Create users'],
            ['name' => 'users.edit', 'module' => 'users', 'description' => 'Edit users'],
            ['name' => 'users.delete', 'module' => 'users', 'description' => 'Delete users'],
            
            // Roles
            ['name' => 'roles.view', 'module' => 'roles', 'description' => 'View roles'],
            ['name' => 'roles.create', 'module' => 'roles', 'description' => 'Create roles'],
            ['name' => 'roles.edit', 'module' => 'roles', 'description' => 'Edit roles'],
            ['name' => 'roles.delete', 'module' => 'roles', 'description' => 'Delete roles'],
            
            // Settings
            ['name' => 'settings.view', 'module' => 'settings', 'description' => 'View settings'],
            ['name' => 'settings.edit', 'module' => 'settings', 'description' => 'Edit settings'],
            
            // Posts
            ['name' => 'posts.view', 'module' => 'posts', 'description' => 'View posts'],
            ['name' => 'posts.create', 'module' => 'posts', 'description' => 'Create posts'],
            ['name' => 'posts.edit', 'module' => 'posts', 'description' => 'Edit posts'],
            ['name' => 'posts.delete', 'module' => 'posts', 'description' => 'Delete posts'],
            
            // Categories
            ['name' => 'categories.view', 'module' => 'categories', 'description' => 'View categories'],
            ['name' => 'categories.create', 'module' => 'categories', 'description' => 'Create categories'],
            ['name' => 'categories.edit', 'module' => 'categories', 'description' => 'Edit categories'],
            ['name' => 'categories.delete', 'module' => 'categories', 'description' => 'Delete categories'],
            
            // Tags
            ['name' => 'tags.view', 'module' => 'tags', 'description' => 'View tags'],
            ['name' => 'tags.create', 'module' => 'tags', 'description' => 'Create tags'],
            ['name' => 'tags.edit', 'module' => 'tags', 'description' => 'Edit tags'],
            ['name' => 'tags.delete', 'module' => 'tags', 'description' => 'Delete tags'],
            
            // Team
            ['name' => 'team.view', 'module' => 'team', 'description' => 'View team members'],
            ['name' => 'team.create', 'module' => 'team', 'description' => 'Create team members'],
            ['name' => 'team.edit', 'module' => 'team', 'description' => 'Edit team members'],
            ['name' => 'team.delete', 'module' => 'team', 'description' => 'Delete team members'],
            
            // Gallery
            ['name' => 'gallery.view', 'module' => 'gallery', 'description' => 'View gallery'],
            ['name' => 'gallery.create', 'module' => 'gallery', 'description' => 'Create gallery items'],
            ['name' => 'gallery.edit', 'module' => 'gallery', 'description' => 'Edit gallery items'],
            ['name' => 'gallery.delete', 'module' => 'gallery', 'description' => 'Delete gallery items'],
            
            // Carousel
            ['name' => 'carousel.view', 'module' => 'carousel', 'description' => 'View carousel'],
            ['name' => 'carousel.create', 'module' => 'carousel', 'description' => 'Create carousel slides'],
            ['name' => 'carousel.edit', 'module' => 'carousel', 'description' => 'Edit carousel slides'],
            ['name' => 'carousel.delete', 'module' => 'carousel', 'description' => 'Delete carousel slides'],
            
            // Members
            ['name' => 'members.view', 'module' => 'members', 'description' => 'View members'],
            ['name' => 'members.create', 'module' => 'members', 'description' => 'Create members'],
            ['name' => 'members.edit', 'module' => 'members', 'description' => 'Edit members'],
            ['name' => 'members.delete', 'module' => 'members', 'description' => 'Delete members'],
            
            // Donations
            ['name' => 'donations.view', 'module' => 'donations', 'description' => 'View donations'],
            ['name' => 'donations.edit', 'module' => 'donations', 'description' => 'Edit donations'],
            ['name' => 'donations.delete', 'module' => 'donations', 'description' => 'Delete donations'],
            
            // Newsletters
            ['name' => 'newsletters.view', 'module' => 'newsletters', 'description' => 'View newsletters'],
            ['name' => 'newsletters.create', 'module' => 'newsletters', 'description' => 'Send newsletters'],
            ['name' => 'newsletters.delete', 'module' => 'newsletters', 'description' => 'Delete subscribers'],
            
            // Contacts
            ['name' => 'contacts.view', 'module' => 'contacts', 'description' => 'View contacts'],
            ['name' => 'contacts.edit', 'module' => 'contacts', 'description' => 'Reply to contacts'],
            ['name' => 'contacts.delete', 'module' => 'contacts', 'description' => 'Delete contacts'],
            
            // Documents
            ['name' => 'documents.view', 'module' => 'documents', 'description' => 'View documents'],
            ['name' => 'documents.create', 'module' => 'documents', 'description' => 'Create documents'],
            ['name' => 'documents.edit', 'module' => 'documents', 'description' => 'Edit documents'],
            ['name' => 'documents.delete', 'module' => 'documents', 'description' => 'Delete documents'],
            
            // FAQs
            ['name' => 'faqs.view', 'module' => 'faqs', 'description' => 'View FAQs'],
            ['name' => 'faqs.create', 'module' => 'faqs', 'description' => 'Create FAQs'],
            ['name' => 'faqs.edit', 'module' => 'faqs', 'description' => 'Edit FAQs'],
            ['name' => 'faqs.delete', 'module' => 'faqs', 'description' => 'Delete FAQs'],
            
            // Events
            ['name' => 'events.view', 'module' => 'events', 'description' => 'View events'],
            ['name' => 'events.create', 'module' => 'events', 'description' => 'Create events'],
            ['name' => 'events.edit', 'module' => 'events', 'description' => 'Edit events'],
            ['name' => 'events.delete', 'module' => 'events', 'description' => 'Delete events'],
            
            // Audit
            ['name' => 'audit.view', 'module' => 'audit', 'description' => 'View audit logs'],
            ['name' => 'audit.delete', 'module' => 'audit', 'description' => 'Clear audit logs'],
            
            // Analytics
            ['name' => 'analytics.view', 'module' => 'analytics', 'description' => 'View analytics'],
            
            // Backup
            ['name' => 'backup.view', 'module' => 'backup', 'description' => 'View backups'],
            ['name' => 'backup.create', 'module' => 'backup', 'description' => 'Create backups'],
            ['name' => 'backup.delete', 'module' => 'backup', 'description' => 'Delete backups'],
        ];

        foreach ($permissions as $permission) {
            // Check if permission already exists
            $exists = $this->db->table('permissions')
                ->where('name', $permission['name'])
                ->get()
                ->getRow();

            if (!$exists) {
                $permission['created_at'] = date('Y-m-d H:i:s');
                $permission['updated_at'] = date('Y-m-d H:i:s');
                $this->db->table('permissions')->insert($permission);
            }
        }
    }
}