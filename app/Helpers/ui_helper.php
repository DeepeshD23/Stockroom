<?php

function icon(string $name): string
{
    static $paths = [
        'dashboard' => 'M3 3h7v7H3z M14 3h7v7h-7z M3 14h7v7H3z M14 14h7v7h-7z',
        'box' => 'M12 2 2.7 7v10l9.3 5 9.3-5V7L12 2ZM3 7l9 5 9-5M12 12v10M7.5 4.6l9.3 5v4',
        'swap' => 'M3 7h18l-4-4M21 17H3l4 4',
        'users' => 'M15 21v-2a5 5 0 0 0-5-5H7a5 5 0 0 0-5 5v2M12.5 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0M16 3.5a4 4 0 0 1 0 7M17 14a5 5 0 0 1 5 5v2',
        'user' => 'M16 7a4 4 0 1 1-8 0 4 4 0 1 1 8 0M4 21v-2a5 5 0 0 1 5-5h6a5 5 0 0 1 5 5v2',
        'shield' => 'M12 2c2 2 6 3 9 3v6c0 5-4 9-9 11-5-2-9-6-9-11V5c3 0 7-1 9-3ZM8 12l3 3 5-6',
        'logout' => 'M10 3H4v18h6M9 12h12m-5-5 5 5-5 5',
        'lock' => 'M5 10h14v11H5zM8 10V7a4 4 0 0 1 8 0v3M12 15v2',
        'eye' => 'M2 12s3-7 10-7 10 7 10 7-3 7-10 7S2 12 2 12ZM15 12a3 3 0 1 1-6 0 3 3 0 1 1 6 0',
        'right' => 'M4 12h16m-6-6 6 6-6 6',
        'add' => 'M5 12h14M12 5v14',
        'minus' => 'M5 12h14',
        'close' => 'M6 6l12 12M18 6 6 18',
        'edit' => 'M4 16 16.5 3.5a2.8 2.8 0 0 1 4 4L8 20l-5 1 1-5ZM14 6l4 4',
        'archive' => 'M3 4h18v5H3zM5 9v11h14V9M10 13h4',
        'search' => 'M17 10a7 7 0 1 1-14 0 7 7 0 1 1 14 0M15 15l6 6',
        'menu' => 'M3 6h18M3 12h18M3 18h18',
        'layers' => 'M12 2 2 7l10 5 10-5-10-5ZM2 12l10 5 10-5M2 17l10 5 10-5',
        'alert' => 'M10.3 4 2 18a2 2 0 0 0 1.7 3h16.6a2 2 0 0 0 1.7-3L13.7 4a2 2 0 0 0-3.4 0ZM12 10v4m0 3v.2',
        'money' => 'M6 4h13M6 9h13M7 4h3a5 5 0 0 1 0 10H7l8 7',
        'delete' => 'M3 6h18M9 6V3h6v3M5 6l1 15h12l1-15M10 10v7m4-7v7',
    ];

    return '<svg aria-hidden="true" class="icon" viewBox="0 0 24 24"><path d="' . $paths[$name] . '"/></svg>';
}

function brand(): string
{
    return '<span class="brand"><img src="/mark.svg" width="36" height="36" alt="">Stockroom</span>';
}

function stock_label(array $product): string
{
    if ($product['quantity'] == 0) {
        return '<span class="badge red">Out of stock</span>';
    }
    if ($product['quantity'] <= $product['reorder_level']) {
        return '<span class="badge amber">Low stock</span>';
    }

    return '<span class="badge green">In stock</span>';
}
