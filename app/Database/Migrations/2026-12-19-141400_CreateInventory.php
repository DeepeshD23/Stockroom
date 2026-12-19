<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateInventory extends Migration
{
    public function up(): void
    {
        $id = ['type' => 'INT'];
        $flag = ['type' => 'TINYINT', 'default' => 0];
        $text = static fn (int $size) => ['type' => 'VARCHAR', 'constraint' => $size];

        $this->forge->addField('id');
        $this->forge->addField([
            'name' => $text(60),
            'is_superadmin' => $flag,
            'permissions' => ['type' => 'TEXT'],
        ]);
        $this->forge->addUniqueKey('name');
        $this->forge->createTable('roles');

        $this->forge->addField('id');
        $this->forge->addField([
            'username' => $text(50),
            'name' => $text(80),
            'password_hash' => $text(255),
            'role_id' => $id,
            'active' => ['type' => 'TINYINT', 'default' => 1],
            'session_version' => $id + ['default' => 1],
        ]);
        $this->forge->addUniqueKey('username');
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('users');

        $this->forge->addField('id');
        $this->forge->addField([
            'sku' => $text(40),
            'name' => $text(120),
            'category' => $text(60),
            'price' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'quantity' => $id + ['default' => 0],
            'reorder_level' => $id,
            'archived' => $flag,
        ]);
        $this->forge->addUniqueKey('sku');
        $this->forge->createTable('products');

        $this->forge->addField('id');
        $this->forge->addField([
            'product_id' => $id,
            'user_id' => $id,
            'change_qty' => ['type' => 'INT'],
            'balance' => $id,
            'note' => $text(200),
            'created_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addForeignKey('product_id', 'products', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'RESTRICT', 'RESTRICT');
        $this->forge->createTable('movements');
    }

    public function down(): void
    {
        foreach (['movements', 'products', 'users', 'roles'] as $table) {
            $this->forge->dropTable($table);
        }
    }
}
