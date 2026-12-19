<?= $this->extend('layout') ?>
<?= $this->section('actions') ?>
<a class="button" href="/admin/roles"><?= icon('shield') ?> Manage roles</a>
<?php if ($roles): ?><button class="primary" data-open="user"><?= icon('add') ?> Add user</button><?php endif ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php if (! $roles): ?><p class="notice">Create a role before adding users.</p><?php endif ?>
<section class="panel scroll">
    <table>
        <thead><tr><th>Name</th><th>Username</th><th>Role</th><th>Status</th><th>Actions</th></tr></thead>
        <tbody>
        <?php foreach ($users as $user): ?>
            <tr>
                <td><b><?= esc($user['name']) ?></b></td><td><?= esc($user['username']) ?></td><td><?= esc($user['role']) ?></td>
                <td><?= $user['active'] ? '<span class="badge green">Active</span>' : '<span class="badge red">Disabled</span>' ?></td>
                <td>
                    <?php if ($user['is_superadmin']): ?>
                        <a href="/account">My account</a>
                    <?php else: ?>
                        <div class="row-actions" data-record="<?= esc(json_encode($user), 'attr') ?>"><button data-open="user"><?= icon('edit') ?> Edit</button></div>
                    <?php endif ?>
                </td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table>
</section>
<dialog id="user" aria-labelledby="user-title">
    <form method="post" class="form" action="/admin/users">
        <?= csrf_field() ?>
        <div class="dialog-head"><h2 id="user-title">Add user</h2><button type="button" data-close aria-label="Close"><?= icon('close') ?></button></div>
        <label>Full name<input name="name" required maxlength="80" autocomplete="off"></label>
        <label>Username<input name="username" required pattern="[A-Za-z0-9._\-]{3,50}" maxlength="50" autocomplete="off" title="3–50 letters, numbers, dots, underscores or hyphens"></label>
        <label>Password<input type="password" name="password" autocomplete="new-password" required minlength="8" maxlength="72" placeholder="At least 8 characters"></label>
        <label>Role<select name="role_id" required>
            <option value="">Select a role</option>
            <?php foreach ($roles as $role): ?><option value="<?= $role['id'] ?>"><?= esc($role['name']) ?></option><?php endforeach ?>
        </select></label>
        <label class="check"><input type="checkbox" name="active" value="1" checked>Active account</label>
        <div class="actions"><button type="button" data-close>Cancel</button><button class="primary">Save user</button></div>
    </form>
</dialog>
<?= $this->endSection() ?>
