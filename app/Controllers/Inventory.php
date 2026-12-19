<?php

namespace App\Controllers;

use CodeIgniter\Database\BaseBuilder;

class Inventory extends BaseController
{
    private function ledger(): BaseBuilder
    {
        return $this->db->table('movements')
            ->select('movements.*, products.name, products.sku, users.username')
            ->join('products', 'products.id = movements.product_id')
            ->join('users', 'users.id = movements.user_id')->orderBy('movements.id', 'DESC');
    }

    public function dashboard()
    {
        if (! $this->identity->can('view')) {
            return $this->page('dashboard', 'Overview');
        }
        $stats = $this->db->table('products')->where('archived', 0)
            ->select('COUNT(*) AS total, SUM(quantity) AS units, SUM(quantity * price) AS worth,
                SUM(CASE WHEN quantity = 0 THEN 1 ELSE 0 END) AS empty_count,
                SUM(CASE WHEN quantity > 0 AND quantity <= reorder_level THEN 1 ELSE 0 END) AS low_count', false)
            ->get()->getRowArray();
        $alerts = $this->db->table('products')->where('archived', 0)->where('quantity <= reorder_level', null, false)
            ->orderBy('quantity')->orderBy('name')->get(5)->getResultArray();
        $rows = $this->identity->can('history') ? $this->ledger()->get(5)->getResultArray() : [];

        return $this->page('dashboard', 'Overview', compact('stats', 'alerts', 'rows'));
    }

    private function search(BaseBuilder $query, array $columns): string
    {
        $term = $this->request->getGet('q');
        $term = is_string($term) ? mb_substr(trim($term), 0, 100) : '';
        if ($term !== '') {
            $query->groupStart();
            foreach ($columns as $column) {
                $query->orLike($column, $term);
            }
            $query->groupEnd();
        }

        return $term;
    }

    private function paginate(BaseBuilder $query): array
    {
        $count = $query->countAllResults(false);
        $pages = max(1, (int) ceil($count / 20));
        $page = min($pages, max(1, (int) $this->request->getGet('page')));
        $rows = $query->get(20, ($page - 1) * 20)->getResultArray();

        return compact('rows', 'count', 'page', 'pages');
    }

    public function products()
    {
        $status = $this->request->getGet('status');
        $status = in_array($status, ['low', 'empty', 'healthy', 'archived', 'alerts'], true) ? $status : '';
        $query = $this->db->table('products')->where('archived', (int) ($status === 'archived'))->orderBy('name')->orderBy('id');
        $term = $this->search($query, ['name', 'sku', 'category']);
        match ($status) {
            'alerts' => $query->where('quantity <= reorder_level', null, false),
            'low' => $query->where('quantity >', 0)->where('quantity <= reorder_level', null, false),
            'empty' => $query->where('quantity', 0),
            'healthy' => $query->where('quantity > reorder_level', null, false),
            default => null,
        };

        return $this->page('products', 'Products', compact('term', 'status') + $this->paginate($query));
    }

    public function movements()
    {
        $query = $this->ledger();
        $term = $this->search($query, ['products.name', 'products.sku', 'users.username', 'movements.note']);
        $status = $this->request->getGet('status');
        $status = in_array($status, ['in', 'out'], true) ? $status : '';
        if ($status) {
            $query->where($status === 'in' ? 'change_qty >' : 'change_qty <', 0);
        }

        return $this->page('movements', 'Stock movements', compact('term', 'status') + $this->paginate($query));
    }

    public function create()
    {
        return $this->saveProduct(null);
    }

    public function edit(int $id)
    {
        return $this->saveProduct($id);
    }

    private function saveProduct(?int $id)
    {
        $data = [];
        foreach (['name', 'category', 'price', 'reorder_level'] as $key) {
            $data[$key] = $this->field($key);
        }
        if (! $this->validateData($data, [
            'name' => 'required|max_length[120]',
            'category' => 'required|max_length[60]',
            'price' => 'required|regex_match[/^\d{1,10}(?:\.\d{1,2})?$/D]',
            'reorder_level' => 'required|is_natural|less_than[1000000000]',
        ])) {
            return $this->error('products', 'Check the product details. Use a non-negative price and a whole reorder level.');
        }
        $products = $this->db->table('products');
        if ($id === null) {
            $data['sku'] = strtoupper($this->field('sku'));
            if (! preg_match('/^[A-Z0-9._-]{1,40}$/D', $data['sku']) || $products->where('sku', $data['sku'])->countAllResults()) {
                return $this->error('products', 'Use a unique SKU with letters, numbers, dots, hyphens or underscores. Check archived products too.');
            }
            $saved = $products->insert($data);
        } else {
            if (! $products->where(['id' => $id, 'archived' => 0])->countAllResults()) {
                return $this->error('products', 'Active product not found.');
            }
            $saved = $products->where(['id' => $id, 'archived' => 0])->update($data);
        }

        return $saved ? redirect()->to('products')->with('success', 'Product saved.')
            : $this->error('products', 'Could not save product.');
    }

    public function archive(int $id)
    {
        if (! in_array($this->field('action'), ['archive', 'restore'], true)) {
            return $this->error('products', 'Choose archive or restore.');
        }
        $archived = (int) ($this->field('action') === 'archive');
        $this->db->table('products')->where(['id' => $id, 'quantity' => 0, 'archived' => 1 - $archived])
            ->update(['archived' => $archived]);
        if ($this->db->affectedRows() !== 1) {
            return $this->error('products', 'Only products with zero stock can be archived or restored.');
        }

        return redirect()->to('products')->with('success', $archived ? 'Product archived.' : 'Product restored.');
    }

    public function receive()
    {
        return $this->adjust(1);
    }

    public function issue()
    {
        return $this->adjust(-1);
    }

    private function adjust(int $direction)
    {
        $id = $this->field('product_id');
        $units = $this->field('quantity');
        $note = $this->field('note');
        if (! ctype_digit($id) || ! preg_match('/^[1-9]\d{0,8}$/D', $units) || mb_strlen($note) > 200) {
            return $this->error('products', 'Choose a product and enter a positive whole quantity up to 999,999,999.');
        }
        $delta = $direction * (int) $units;

        // A guarded update locks the product until its ledger entry is committed.
        $this->db->transBegin();
        $updated = $this->db->table('products')->where(['id' => $id, 'archived' => 0])
            ->where('quantity >=', max(0, -$delta))->where('quantity <=', 999999999 - max(0, $delta))
            ->set('quantity', 'quantity + (' . $delta . ')', false)->update();
        if (! $updated || $this->db->affectedRows() !== 1) {
            $this->db->transRollback();

            return $this->error('products', 'Check available stock. The product must be active and its balance between 0 and 999,999,999.');
        }
        $product = $this->db->table('products')->where('id', $id)->get()->getRowArray();
        $this->db->table('movements')->insert([
            'product_id' => $id, 'user_id' => $this->identity->user['id'], 'change_qty' => $delta,
            'balance' => $product['quantity'], 'note' => $note, 'created_at' => date('Y-m-d H:i:s'),
        ]);
        if (! $this->db->transStatus()) {
            $this->db->transRollback();

            return $this->error('products', 'Could not record movement. Stock unchanged.');
        }
        $this->db->transCommit();

        return redirect()->to('products')->with('success', $product['sku'] . ' updated. On hand: ' . $product['quantity']);
    }
}
