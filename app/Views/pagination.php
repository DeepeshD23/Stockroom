<div class="pagination">
    <span><?= number_format($count) ?> <?= $count === 1 ? 'result' : 'results' ?></span>
    <?php if ($pages > 1): ?>
        <?php if ($page > 1): ?><a href="?<?= esc(http_build_query(['page' => $page - 1, 'q' => $term, 'status' => $status])) ?>">Previous</a><?php endif ?>
        Page <?= $page ?> of <?= $pages ?>
        <?php if ($page < $pages): ?><a href="?<?= esc(http_build_query(['page' => $page + 1, 'q' => $term, 'status' => $status])) ?>">Next</a><?php endif ?>
    <?php endif ?>
</div>
