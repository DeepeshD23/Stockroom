<?= $this->extend('layout') ?>
<?= $this->section('actions') ?>
<?php if ($identity->can('view')): ?>
    <a href="/products" class="button"><?= icon('box') ?> Manage inventory</a>
    <?= view('add_button', compact('identity')) ?>
<?php endif ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<?php if (! $identity->can('view')): ?>
    <div class="panel empty"><?= icon('shield') ?><h2>No inventory access</h2><p>Contact your superadmin to request permissions.</p></div>
<?php else:
    $low = (int) $stats['low_count'];
    $out = (int) $stats['empty_count'];
    $total = (int) $stats['total'];
    $healthy = $total - $low - $out;
?>
    <div class="metrics">
        <?php foreach ([
            ['box', 'Total products', number_format($total), ''],
            ['layers', 'Units on hand', number_format((float) $stats['units']), ''],
            ['money', 'Inventory value', '₹' . number_format((float) $stats['worth'], 2), ''],
            ['alert', 'Needs restocking', number_format($low + $out), '?status=alerts'],
        ] as [$symbol, $label, $number, $query]): ?>
            <a class="panel metric" href="/products<?= $query ?>"><span><?= icon($symbol) ?><?= $label ?></span><strong><?= $number ?></strong></a>
        <?php endforeach ?>
    </div>
    <div class="overview">
        <section class="panel">
            <div class="panel-head"><h2>Stock health</h2></div>
            <div class="health">
                <div class="donut" <?php if ($total): ?>style="--ok:<?= $healthy * 100 / $total ?>%;--low:<?= ($healthy + $low) * 100 / $total ?>%"<?php endif ?>>
                    <div><strong><?= number_format($total) ?></strong><?= $total === 1 ? 'Product' : 'Products' ?></div>
                </div>
                <div class="legend">
                    <a href="/products?status=healthy"><i></i>In stock <b><?= $healthy ?></b></a>
                    <a href="/products?status=low"><i></i>Low stock <b><?= $low ?></b></a>
                    <a href="/products?status=empty"><i></i>Out of stock <b><?= $out ?></b></a>
                </div>
            </div>
        </section>
        <section class="panel">
            <div class="panel-head"><h2>Restock alerts</h2><a href="/products?status=alerts">View all <?= icon('right') ?></a></div>
            <?php if (! $alerts): ?>
                <div class="empty"><img src="/parcel.svg" width="92" alt=""><h3><?= $total ? 'Stock levels look good' : 'No products yet' ?></h3>
                <p><?= $total ? 'All products are above their reorder levels.' : 'Products at or below their reorder level will appear here.' ?></p></div>
            <?php else: ?>
                <?php foreach ($alerts as $product): ?>
                    <a class="alert-row" href="/products?q=<?= rawurlencode($product['sku']) ?>"><span><?= esc($product['name']) ?><small><?= esc($product['sku']) ?></small></span><strong><?= $product['quantity'] ?> left</strong><?= stock_label($product) ?></a>
                <?php endforeach ?>
            <?php endif ?>
        </section>
    </div>
    <?php if ($identity->can('history')): ?>
        <section class="panel">
            <div class="panel-head"><h2>Recent movements</h2><a href="/movements">View all <?= icon('right') ?></a></div>
            <?= view('ledger', ['rows' => $rows]) ?>
        </section>
    <?php endif ?>
    <?= view('product_form', compact('identity')) ?>
<?php endif ?>
<?= $this->endSection() ?>
