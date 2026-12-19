<?= $this->extend('layout') ?>
<?= $this->section('actions') ?>
<a class="button" href="/products"><?= icon('box') ?> Manage inventory</a>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<section class="panel">
    <?= view('toolbar', ['term' => $term, 'status' => $status, 'placeholder' => 'Search products, users or notes', 'options' => ['' => 'All movements', 'in' => 'Stock in', 'out' => 'Stock out']]) ?>
    <?= view('ledger', compact('rows')) ?>
    <?= view('pagination', compact('count', 'pages', 'page', 'term', 'status')) ?>
</section>
<?= $this->endSection() ?>
