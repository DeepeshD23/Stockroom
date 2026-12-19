<?= view('head', compact('title')) ?>
<body class="login">
    <main class="signin">
        <?= brand() ?>
        <section>
            <h1>Welcome back</h1>
            <p>Sign in to your inventory workspace.</p>
            <?= view('messages') ?>
            <form method="post" action="/login">
                <?= csrf_field() ?>
                <label>Username
                    <span class="input-wrap"><?= icon('user') ?><input name="username" placeholder="Enter your username" autocomplete="username" required maxlength="50"></span>
                </label>
                <label for="password">Password</label>
                <div class="input-wrap"><?= icon('lock') ?><input type="password" name="password" id="password" placeholder="Enter your password" autocomplete="current-password" required maxlength="72">
                    <button type="button" class="reveal" aria-label="Show password" aria-pressed="false"><?= icon('eye') ?></button>
                </div>
                <button class="primary sign" type="submit">Sign in <?= icon('right') ?></button>
            </form>
        </section>
        <small><?= icon('shield') ?> Role-based access</small>
    </main>
    <aside class="art" aria-hidden="true"><img src="/warehouse.svg" alt=""></aside>
</body>
</html>
