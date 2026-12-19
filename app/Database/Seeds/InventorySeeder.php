<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InventorySeeder extends Seeder
{
    public function run(): void
    {
        if ($this->db->table('users')->countAll() > 0) {
            return;
        }

        $password = (string) getenv('INVENTORY_ADMIN_PASSWORD');
        if (strlen($password) < 8 || strlen($password) > 72) {
            throw new \RuntimeException('Set INVENTORY_ADMIN_PASSWORD to an initial password of 8–72 bytes.');
        }

        $this->db->transStart();
        $this->db->table('roles')->insert(['name' => 'Superadmin', 'is_superadmin' => 1, 'permissions' => '[]']);
        $this->db->table('users')->insert([
            'username' => 'admin',
            'name' => 'Admin',
            'password_hash' => password_hash($password, PASSWORD_DEFAULT),
            'role_id' => $this->db->insertID(),
        ]);
        foreach (['Stock clerk' => ['view', 'receive', 'issue', 'history'], 'Viewer' => ['view']] as $name => $permissions) {
            $this->db->table('roles')->insert(['name' => $name, 'permissions' => json_encode($permissions)]);
        }
        $this->db->transComplete();
        if (! $this->db->transStatus()) {
            throw new \RuntimeException('Unable to initialize inventory accounts.');
        }
    }
}
