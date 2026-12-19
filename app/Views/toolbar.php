<form class="toolbar" method="get">
    <div class="input-wrap"><?= icon('search') ?><input type="search" name="q" value="<?= esc($term) ?>" aria-label="Search" maxlength="100" placeholder="<?= esc($placeholder) ?>"></div>
    <select name="status" aria-label="Filter by status">
        <?php foreach ($options as $key => $label): ?>
            <option value="<?= $key ?>" <?= $key === $status ? 'selected' : '' ?>><?= $label ?></option>
        <?php endforeach ?>
    </select>
    <button>Search</button>
    <?php if ($term !== '' || $status !== ''): ?><a href="<?= esc(current_url()) ?>">Clear</a><?php endif ?>
</form>
