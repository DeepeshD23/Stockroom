<?php foreach (['error', 'success'] as $kind): ?>
    <?php if ($message = session()->getFlashdata($kind)): ?>
        <div role="alert" class="notice <?= $kind ?>"><?= esc($message) ?></div>
    <?php endif ?>
<?php endforeach ?>
