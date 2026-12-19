<?= view('head', compact('title')) ?>
<body class="workspace">
<div class="overlay" data-menu></div>
<aside class="sidebar" id="sidebar">
    <a href="/"><?= brand() ?></a>
    <nav>
        <small>Workspace</small>
        <?php foreach ([
            ['/', 'dashboard', 'Overview', null],
            ['/products', 'box', 'Products', 'view'],
            ['/movements', 'swap', 'Stock movements', 'history'],
            ['/admin/users', 'users', 'Users', 'superadmin'],
            ['/admin/roles', 'shield', 'Roles & permissions', 'superadmin'],
            ['/account', 'user', 'My account', null],
        ] as [$url, $symbol, $label, $permission]): ?>
            <?php if ($permission && ! $identity->can($permission)) continue ?>
            <?php if ($label === 'Users'): ?><small>Administration</small><?php endif ?>
            <?php if ($label === 'My account'): ?><small>Settings</small><?php endif ?>
            <a href="<?= $url ?>" <?= $title === $label ? 'aria-current="page"' : '' ?>><?= icon($symbol) ?><?= esc($label) ?></a>
        <?php endforeach ?>
    </nav>
    <div class="profile">
        <a href="/account" title="My account">
            <span class="avatar"><?= esc(mb_strtoupper(mb_substr($identity->user['name'], 0, 1))) ?></span>
            <span><?= esc($identity->user['name']) ?><small><?= esc($identity->user['role']) ?></small></span>
        </a>
        <form method="post" action="/logout"><?= csrf_field() ?><button aria-label="Sign out" title="Sign out"><?= icon('logout') ?></button></form>
    </div>
</aside>
<main class="content">
    <div class="mobile"><button data-menu aria-label="Toggle navigation" aria-controls="sidebar"><?= icon('menu') ?></button><?= brand() ?></div>
    <header>
        <h1><?= esc($title) ?></h1>
        <div class="actions"><?= $this->renderSection('actions') ?></div>
    </header>
    <?= view('messages') ?>
    <?= $this->renderSection('content') ?>
</main>
</body>
</html>
