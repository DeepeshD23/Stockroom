<?php if ($identity->can('create') || $identity->can('edit')): ?>
<dialog id="product" aria-labelledby="product-title">
    <form method="post" class="form" action="/products">
        <?= csrf_field() ?>
        <div class="dialog-head"><h2 id="product-title">Add product</h2><button type="button" data-close aria-label="Close"><?= icon('close') ?></button></div>
        <label>Product name<input name="name" required maxlength="120" placeholder="e.g. Wireless keyboard"></label>
        <div class="pair">
            <label>SKU<input name="sku" required maxlength="40" placeholder="KB-001" pattern="[A-Za-z0-9._\-]+" title="Letters, numbers, dots, underscores or hyphens"></label>
            <label>Category<input name="category" required maxlength="60" placeholder="Accessories"></label>
        </div>
        <div class="pair">
            <label>Unit price (₹)<input name="price" required type="number" min="0" max="9999999999.99" step="0.01" placeholder="0.00"></label>
            <label>Reorder level<input name="reorder_level" type="number" required min="0" max="999999999" value="5"></label>
        </div>
        <p class="opening">New products start at zero. Use Stock in to record the opening balance.</p>
        <div class="actions"><button type="button" data-close>Cancel</button><button class="primary">Save product</button></div>
    </form>
</dialog>
<?php endif ?>
