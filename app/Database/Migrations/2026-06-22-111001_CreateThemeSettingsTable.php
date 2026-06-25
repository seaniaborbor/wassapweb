<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateThemeSettingsTable extends Migration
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
            'theme_name' => [
                'type' => 'VARCHAR',
                'constraint' => 100,
                'unique' => true,
            ],
            'theme_version' => [
                'type' => 'VARCHAR',
                'constraint' => 20,
                'default' => '1.0.0',
            ],
            'is_active' => [
                'type' => 'BOOLEAN',
                'default' => 0,
            ],
            'settings' => [
                'type' => 'JSON',
                'null' => true,
            ],
            'css_overrides' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],
            'js_overrides' => [
                'type' => 'LONGTEXT',
                'null' => true,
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
        $this->forge->addKey('is_active');
        $this->forge->createTable('theme_settings');
    }

    public function down()
    {
        $this->forge->dropTable('theme_settings', true);
    }
}