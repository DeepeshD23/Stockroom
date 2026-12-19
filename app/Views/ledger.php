<?php if (! $rows): ?>
    <div class="empty"><?= icon('swap') ?><h3>No stock movements found</h3><p>Record stock in or out from the Products page.</p></div>
<?php else: ?>
    <div class="scroll"><table>
        <thead><tr><th>Date & time</th><th>Product / SKU</th><th>Movement</th><th>Balance</th><th>Recorded by</th><th>Note</th></tr></thead>
        <tbody>
        <?php foreach ($rows as $row): ?>
            <tr>
                <td><?= date('d M Y, H:i', strtotime($row['created_at'])) ?></td>
                <td><b><?= esc($row['name']) ?></b><small><?= esc($row['sku']) ?></small></td>
                <td><span class="badge <?= $row['change_qty'] > 0 ? 'green' : 'amber' ?>"><?= $row['change_qty'] > 0 ? 'In +' : 'Out ' ?><?= number_format($row['change_qty']) ?></span></td>
                <td><?= number_format($row['balance']) ?></td><td><?= esc($row['username']) ?></td><td><?= esc($row['note']) ?: '—' ?></td>
            </tr>
        <?php endforeach ?>
        </tbody>
    </table></div>
<?php endif ?>
