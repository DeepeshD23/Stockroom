'use strict';

// Keep column labels alongside values when narrow screens stack table rows.
document.querySelectorAll('table').forEach(table => {
    const headings = Array.from(table.querySelectorAll('th'), cell => cell.textContent);
    table.querySelectorAll('td').forEach(cell => {
        cell.dataset.label = headings[cell.cellIndex];
    });
});

document.querySelector('.reveal')?.addEventListener('click', event => {
    const input = document.getElementById('password');
    const show = input.type === 'password';
    input.type = show ? 'text' : 'password';
    event.currentTarget.setAttribute('aria-pressed', String(show));
    event.currentTarget.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
});

document.querySelectorAll('[data-menu]').forEach(button => {
    button.addEventListener('click', () => document.body.classList.toggle('menu-open'));
});
document.addEventListener('keydown', event => {
    if (event.key === 'Escape') document.body.classList.remove('menu-open');
});

document.querySelectorAll('[data-confirm]').forEach(form => {
    form.addEventListener('submit', event => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    });
});
document.querySelectorAll('[data-close]').forEach(button => {
    button.addEventListener('click', () => button.closest('dialog').close());
});

const permissions = document.querySelectorAll('#role input[type="checkbox"]');
permissions.forEach(box => {
    box.addEventListener('change', () => {
        if (box.checked) permissions[0].checked = true;
        else if (box === permissions[0]) permissions.forEach(item => item.checked = false);
    });
});

function openEditor(button) {
    const kind = button.dataset.open;
    const dialog = document.getElementById(kind);
    const form = dialog.querySelector('form');
    const fields = form.elements;
    const item = JSON.parse(button.closest('[data-record]')?.dataset.record || 'null');
    form.reset();
    if (kind === 'stock') {
        const incoming = button.dataset.type === 'in';
        dialog.querySelector('h2').textContent = incoming ? 'Stock in' : 'Stock out';
        dialog.querySelector('.stock-name').textContent = item.name;
        dialog.querySelector('.stock-balance').textContent = item.sku + ' · ' + item.quantity + ' on hand';
        form.action = '/stock/' + button.dataset.type;
        fields.product_id.value = item.id;
        fields.quantity.max = incoming ? 999999999 - Number(item.quantity) : Number(item.quantity);
    } else {
        const paths = {role: '/admin/roles', product: '/products', user: '/admin/users'};
        const verb = item ? 'Edit' : (kind === 'role' ? 'Create' : 'Add');
        dialog.querySelector('h2').textContent = verb + ' ' + kind;
        form.action = paths[kind] + (item ? '/' + item.id : '');
        if (item) {
            for (const key of ['name', 'sku', 'category', 'price', 'reorder_level', 'username', 'role_id']) {
                if (fields.namedItem(key)) fields.namedItem(key).value = item[key];
            }
        }
        if (kind === 'product') {
            fields.sku.readOnly = Boolean(item);
            dialog.querySelector('.opening').hidden = Boolean(item);
        } else if (kind === 'user') {
            fields.active.checked = !item || Number(item.active) === 1;
            fields.password.required = !item;
            fields.password.placeholder = item ? 'Leave blank to keep current password' : 'At least 8 characters';
        } else {
            const grants = item ? JSON.parse(item.permissions) : [];
            permissions.forEach(box => box.checked = grants.includes(box.value));
        }
    }
    dialog.showModal();
    dialog.scrollTop = 0;
}

document.querySelectorAll('[data-open]').forEach(button => {
    button.addEventListener('click', () => openEditor(button));
});
