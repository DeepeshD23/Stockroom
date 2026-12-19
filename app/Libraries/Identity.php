<?php

namespace App\Libraries;

final class Identity
{
    public const PERMISSIONS = [
        'view'    => ['View inventory', 'See products, prices, stock levels and dashboard totals.'],
        'create'  => ['Add products', 'Create new products with a zero starting balance.'],
        'edit'    => ['Edit products', 'Change names, categories, prices and reorder levels.'],
        'archive' => ['Archive products', 'Archive empty products and restore them later.'],
        'receive' => ['Stock in', 'Record incoming stock and opening balances.'],
        'issue'   => ['Stock out', 'Record outgoing stock.'],
        'history' => ['View movements', 'See stock changes, notes and who recorded them.'],
    ];

    public function __construct(public readonly array $user)
    {
    }

    public static function current(): ?self
    {
        $id = session('user_id');
        if (! $id) {
            return null;
        }

        // Reload grants on each request so a revoked role takes effect immediately.
        $user = db_connect()->table('users')
            ->select('users.id, users.username, users.name, roles.name AS role, roles.is_superadmin, roles.permissions')
            ->join('roles', 'roles.id = users.role_id')
            ->where(['users.id' => $id, 'users.active' => 1, 'users.session_version' => session('version')])
            ->get()->getRowArray();

        return $user ? new self($user) : null;
    }

    public function can(string $permission): bool
    {
        if ($this->user['is_superadmin']) {
            return true;
        }
        $grants = json_decode($this->user['permissions'], true) ?: [];

        return isset(self::PERMISSIONS[$permission]) && in_array('view', $grants, true)
            && in_array($permission, $grants, true);
    }
}
