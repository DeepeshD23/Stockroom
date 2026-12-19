<?= $this->extend('layout') ?>
<?= $this->section('actions') ?>
<?= view('add_button', compact('identity')) ?>
<?= $this->endSection() ?>
<?= $this->section('content') ?>
<section class="panel">
    <?= view('toolbar', [
        'term' => $term, 'status' => $status, 'placeholder' => 'Search products, SKUs or categories',
        'options' => ['' => 'All active products', 'healthy' => 'In stock', 'alerts' => 'Needs restocking', 'low' => 'Low stock', 'empty' => 'Out of stock', 'archived' => 'Archived'],
    ]) ?>
    <?php if (! $rows): ?>
        <div class="empty"><img src="/parcel.svg" width="104" alt=""><h2><?= $term || $status ? 'No matching products' : 'No products yet' ?></h2>
            <p><?= $term || $status ? 'Try another search or clear the filters.' : ($identity->can('create') ? 'Add a product, then record its opening balance with Stock in.' : 'Products will appear here when they are added.') ?></p>
        </div>
    <?php else:
        $actions = $status === 'archived' ? $identity->can('archive') : ($identity->can('edit') || $identity->can('receive') || $identity->can('issue') || $identity->can('archive'));
    ?>
    <div class="scroll"><table>
        <thead><tr><th>Product / SKU</th><th>Category</th><th>Unit price</th><th>On hand</th><th>Reorder at</th><th>Status</th><?php if ($actions): ?><th>Actions</th><?php endif ?></tr></thead>
        <tbody>
        <?php foreach ($rows as $product): ?>
            <tr>
                <td><b><?= esc($product['name']) ?></b><small><?= esc($product['sku']) ?></small></td>
                <td><?= esc($product['category']) ?></td>
                <td>₹<?= number_format($product['price'], 2) ?></td>
                <td><b><?= number_format($product['quantity']) ?></b></td><td><?= number_format($product['reorder_level']) ?></td>
                <td><?= $product['archived'] ? '<span class="badge">Archived</span>' : stock_label($product) ?></td>
                <?php if ($actions): ?>
                <td><div class="row-actions" data-record="<?= esc(json_encode($product), 'attr') ?>">
                    <?php if (! $product['archived']): ?>
                        <?php if ($identity->can('receive')): ?><button data-open="stock" data-type="in"><?= icon('add') ?> Stock in</button><?php endif ?>
                        <?php if ($identity->can('issue')): ?><button data-open="stock" data-type="out" <?= $product['quantity'] ? '' : 'disabled' ?>><?= icon('minus') ?> Stock out</button><?php endif ?>
                        <?php if ($identity->can('edit')): ?><button data-open="product" aria-label="Edit product" title="Edit product"><?= icon('edit') ?></button><?php endif ?>
                    <?php endif ?>
                    <?php if ($identity->can('archive') && ! $product['quantity']): ?>
                        <form method="post" action="/products/<?= $product['id'] ?>/archive" data-confirm="<?= $product['archived'] ? 'Restore' : 'Archive' ?> this product?">
                            <?= csrf_field() ?>
                            <button name="action" value="<?= $product['archived'] ? 'restore' : 'archive' ?>" aria-label="<?= $product['archived'] ? 'Restore' : 'Archive' ?>" title="<?= $product['archived'] ? 'Restore' : 'Archive' ?>"><?= $product['archived'] ? 'Restore' : icon('archive') ?></button>
                        </form>
                    <?php endif ?>
                </div></td>
                <?php endif ?>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
    <?php endif ?>
    <?= view('pagination', compact('count', 'pages', 'page', 'term', 'status')) ?>
</section>
<?= view('product_form', compact('identity')) ?>
<?php if ($identity->can('receive') || $identity->can('issue')): ?>
<dialog id="stock" aria-labelledby="stock-title">
    <form method="post" class="form">
        <?= csrf_field() ?>
        <div class="dialog-head"><h2 id="stock-title">Stock in</h2><button type="button" data-close aria-label="Close"><?= icon('close') ?></button></div>
        <input type="hidden" name="product_id">
        <div><h3 class="stock-name"></h3><p class="stock-balance"></p></div>
        <label>Quantity<input name="quantity" type="number" min="1" required></label>
        <label>Note (optional)<input name="note" maxlength="200" placeholder="Reason or reference number"></label>
        <div class="actions"><button type="button" data-close>Cancel</button><button class="primary">Record movement</button></div>
    </form>
</dialog>
<?php endif ?>
<?= $this->endSection() ?>
