<?= $this->extend('layout') ?>
<?= $this->section('actions') ?>
<button class="primary" data-open="role"><?= icon('add') ?> Create role</button>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<div class="role-list">
    <?php foreach ($roles as $role):
        $root = $role['is_superadmin'];
        $grants = json_decode($role['permissions'], true);
    ?>
    <section class="panel role-card">
        <div class="panel-head">
            <div><h2><?= esc($role['name']) ?></h2><p><?= $role['members'] ?> <?= $role['members'] == 1 ? 'user' : 'users' ?></p></div>
            <?php if ($root): ?>
                <span class="badge"><?= icon('lock') ?> Protected</span>
            <?php else: ?>
                <div class="row-actions" data-record="<?= esc(json_encode($role), 'attr') ?>">
                    <button data-open="role"><?= icon('edit') ?> Edit</button>
                    <?php if (! $role['members']): ?>
                        <form method="post" action="/admin/roles/<?= $role['id'] ?>/delete" data-confirm="Delete this role permanently?">
                            <?= csrf_field() ?><button title="Delete role" aria-label="Delete role"><?= icon('delete') ?></button>
                        </form>
                    <?php endif ?>
                </div>
            <?php endif ?>
        </div>
        <div class="grants">
            <?php if ($root): ?>
                <p>Full inventory access. Only the superadmin can manage users, roles and permissions.</p>
            <?php elseif (! $grants): ?>
                <p>No inventory permissions.</p>
            <?php else: ?>
                <?php foreach ($grants as $key): ?><span class="badge"><?= esc($permissions[$key][0]) ?></span><?php endforeach ?>
            <?php endif ?>
        </div>
    </section>
    <?php endforeach ?>
</div>
<dialog id="role" aria-labelledby="role-title">
    <form method="post" class="form" action="/admin/roles">
        <?= csrf_field() ?>
        <div class="dialog-head"><h2 id="role-title">Create role</h2><button type="button" data-close aria-label="Close"><?= icon('close') ?></button></div>
        <label>Role name<input name="name" required maxlength="60" placeholder="e.g. Warehouse manager"></label>
        <fieldset>
            <legend>Inventory permissions</legend>
            <?php foreach ($permissions as $key => [$label, $description]): ?>
                <label class="check"><input type="checkbox" name="permissions[]" value="<?= $key ?>">
                    <span><?= esc($label) ?><small><?= esc($description) ?></small></span>
                </label>
            <?php endforeach ?>
        </fieldset>
        <div class="actions"><button type="button" data-close>Cancel</button><button class="primary">Save role</button></div>
    </form>
</dialog>
<?= $this->endSection() ?>
