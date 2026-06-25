<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateSeoMetadataTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type' => 'INT',
                'constraint' => 11,
                'unsigned' => true,
                'auto_increment' => true,
            ],
            'page_url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'unique' => true,
            ],
            'page_type' => [
                'type' => 'ENUM',
                'constraint' => ['home', 'page', 'post', 'category', 'tag', 'event', 'product', 'other'],
                'default' => 'page',
            ],
            'title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'description' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
            ],
            'keywords' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
            ],
            'og_title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'og_description' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
            ],
            'og_image' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'og_type' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'twitter_card' => [
                'type' => 'VARCHAR',
                'constraint' => 50,
                'null' => true,
            ],
            'twitter_title' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'twitter_description' => [
                'type' => 'VARCHAR',
                'constraint' => 500,
                'null' => true,
            ],
            'twitter_image' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'canonical_url' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'robots' => [
                'type' => 'VARCHAR',
                'constraint' => 255,
                'null' => true,
            ],
            'schema_markup' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'is_active' => [
                'type' => 'BOOLEAN',
                'default' => 1,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('page_type');
        $this->forge->addKey('is_active');
        $this->forge->createTable('seo_metadata');
    }

    public function down()
    {
        $this->forge->dropTable('seo_metadata', true);
    }
}