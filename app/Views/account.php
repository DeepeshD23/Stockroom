<?= $this->extend('layout') ?>
<?= $this->section('content') ?>
<section class="panel account">
    <div class="panel-head"><div><h2><?= esc($identity->user['name']) ?></h2><p><?= esc($identity->user['username']) ?> · <?= esc($identity->user['role']) ?></p></div></div>
    <form method="post" action="/account" class="form">
        <?= csrf_field() ?>
        <h2>Change password</h2>
        <label>Current password<input name="current" type="password" required autocomplete="current-password"></label>
        <label>New password<input name="password" type="password" required minlength="8" maxlength="72" autocomplete="new-password" placeholder="At least 8 characters"></label>
        <label>Confirm new password<input name="confirm" type="password" required minlength="8" maxlength="72" autocomplete="new-password"></label>
        <p>Changing your password signs you out on all devices.</p>
        <button class="primary">Change password</button>
    </form>
</section>
<?= $this->endSection() ?>
