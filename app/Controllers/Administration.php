<?php

namespace App\Controllers;

use App\Libraries\Identity;

class Administration extends BaseController
{
    public function roles()
    {
        $roles = $this->db->table('roles')->select('roles.*, COUNT(users.id) AS members')
            ->join('users', 'users.role_id = roles.id', 'left')->groupBy('roles.id')
            ->orderBy('roles.is_superadmin', 'DESC')->orderBy('roles.name')->get()->getResultArray();

        return $this->page('roles', 'Roles & permissions', ['roles' => $roles, 'permissions' => Identity::PERMISSIONS]);
    }

    public function saveRole(?int $id = null)
    {
        $name = $this->field('name');
        $grants = $this->request->getPost('permissions') ?? [];
        if (! $name || mb_strlen($name) > 60 || ! is_array($grants)
            || array_filter($grants, static fn ($p) => ! is_string($p) || ! isset(Identity::PERMISSIONS[$p]))) {
            return $this->error('admin/roles', 'Enter a valid role name and permissions.');
        }
        if ($grants && ! in_array('view', $grants, true)) {
            return $this->error('admin/roles', 'View inventory is required for other permissions.');
        }
        if ($this->db->table('roles')->where('name', $name)->where('id !=', $id ?? 0)->countAllResults()) {
            return $this->error('admin/roles', 'This role name is already taken.');
        }

        $roles = $this->db->table('roles');
        $data = ['name' => $name, 'permissions' => json_encode(array_values(array_unique($grants)))];
        if ($id !== null && ! $roles->where(['id' => $id, 'is_superadmin' => 0])->countAllResults()) {
            return $this->error('admin/roles', 'This role cannot be edited.');
        }
        $saved = $id === null ? $roles->insert($data) : $roles->where('id', $id)->update($data);

        return $saved ? redirect()->to('admin/roles')->with('success', 'Role saved.')
            : $this->error('admin/roles', 'Could not save role.');
    }

    public function deleteRole(int $id)
    {
        if ($this->db->table('users')->where('role_id', $id)->countAllResults()) {
            return $this->error('admin/roles', 'Reassign all users before deleting this role.');
        }
        $this->db->table('roles')->where(['id' => $id, 'is_superadmin' => 0])->delete();

        return $this->db->affectedRows() === 1 ? redirect()->to('admin/roles')->with('success', 'Role deleted.')
            : $this->error('admin/roles', 'This role cannot be deleted.');
    }

    public function users()
    {
        $users = $this->db->table('users')
            ->select('users.id, users.username, users.name, users.active, users.role_id, roles.name AS role, roles.is_superadmin')
            ->join('roles', 'roles.id = users.role_id')->orderBy('users.name')->get()->getResultArray();
        $roles = $this->db->table('roles')->where('is_superadmin', 0)->orderBy('name')->get()->getResultArray();

        return $this->page('users', 'Users', compact('users', 'roles'));
    }

    public function saveUser(?int $id = null)
    {
        $name = $this->field('name');
        $username = strtolower($this->field('username'));
        $role = $this->field('role_id');
        $password = $this->request->getPost('password') ?? '';

        if (! $name || mb_strlen($name) > 80 || ! preg_match('/^[a-z0-9_.-]{3,50}$/D', $username)
            || ! ctype_digit($role) || ! $this->db->table('roles')->where(['id' => $role, 'is_superadmin' => 0])->countAllResults()) {
            return $this->error('admin/users', 'Enter a name, valid username and assignable role.');
        }
        if ($this->db->table('users')->where('username', $username)->where('id !=', $id ?? 0)->countAllResults()) {
            return $this->error('admin/users', 'That username is taken.');
        }
        $data = ['name' => $name, 'username' => $username, 'role_id' => $role, 'active' => (int) ($this->field('active') === '1')];
        if ($id === null || $password !== '') {
            if (! is_string($password) || strlen($password) < 8 || strlen($password) > 72 || str_contains($password, "\0")) {
                return $this->error('admin/users', 'Use a password of 8–72 bytes.');
            }
            $data['password_hash'] = password_hash($password, PASSWORD_DEFAULT);
        }

        $users = $this->db->table('users');
        if ($id === null) {
            $saved = $users->insert($data);
        } else {
            $existing = $this->db->table('users')->join('roles', 'roles.id = users.role_id')
                ->where(['users.id' => $id, 'roles.is_superadmin' => 0])->countAllResults();
            if (! $existing) {
                return $this->error('admin/users', 'This account cannot be edited.');
            }
            if (isset($data['password_hash']) || ! $data['active']) {
                $users->set('session_version', 'session_version + 1', false);
            }
            $saved = $users->where('id', $id)->update($data);
        }

        return $saved ? redirect()->to('admin/users')->with('success', 'User saved.')
            : $this->error('admin/users', 'Could not save user.');
    }
}
