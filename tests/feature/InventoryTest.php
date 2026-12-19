<?php

use App\Database\Seeds\InventorySeeder;
use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;

final class InventoryTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $namespace = 'App';
    protected $refresh = true;

    private array $product = [
        'name' => 'Adapter', 'category' => 'Parts', 'sku' => 'A-1',
        'reorder_level' => '2', 'price' => '12.50',
    ];

    protected function setUp(): void
    {
        parent::setUp();
        putenv('INVENTORY_ADMIN_PASSWORD=test-password');
        $this->seed(InventorySeeder::class);
        putenv('INVENTORY_ADMIN_PASSWORD');
    }

    private function asUser(int $id = 1)
    {
        return $this->withSession(['user_id' => $id, 'version' => 1, csrf_token() => csrf_hash()]);
    }

    private function submit(string $path, array $data, int $id = 1)
    {
        return $this->asUser($id)->post($path, $data + [csrf_token() => csrf_hash()]);
    }

    public function testAnonymousRequestsRequireLogin(): void
    {
        $this->get('products')->assertRedirectTo(site_url('login'));
    }

    public function testLoginAndPasswordChange(): void
    {
        $this->withSession([csrf_token() => csrf_hash()])->post('login', [
            'username' => 'admin', 'password' => 'test-password', csrf_token() => csrf_hash(),
        ])->assertRedirectTo(site_url('/'));
        $this->assertEquals(1, session('user_id'));
        $this->submit('account', ['current' => 'test-password', 'password' => 'new-password', 'confirm' => 'new-password'])
            ->assertRedirectTo(site_url('login'));
        $row = $this->db->table('users')->where('id', 1)->get()->getRowArray();
        $this->assertTrue(password_verify('new-password', $row['password_hash']));
        $this->asUser()->get('products')->assertRedirect();
    }

    public function testReassignmentAndRestrictedDashboard(): void
    {
        $data = ['username' => 'worker', 'name' => 'Worker', 'active' => '1'];
        $this->submit('admin/users', $data + ['role_id' => '2', 'password' => 'worker-test']);
        $this->asUser(2)->get('movements')->assertOK();
        $this->submit('admin/users/2', $data + ['role_id' => '3']);
        $this->asUser(2)->get('movements')->assertStatus(403);
        $this->asUser(2)->get('/')->assertDontSee('Recent movements');
        $this->submit('admin/roles/3', ['name' => 'Restricted']);
        $this->asUser(2)->get('/')->assertSee('No inventory access');
        $this->asUser(2)->get('products')->assertStatus(403);
    }

    public function testRoleChangesAndDirectRequests(): void
    {
        $this->submit('admin/roles', ['name' => 'Receiving', 'permissions' => ['view', 'receive']])->assertRedirect();
        $this->seeInDatabase('roles', ['name' => 'Receiving']);
        $this->submit('admin/users', [
            'username' => 'clerk', 'name' => 'Stock Clerk', 'role_id' => '4', 'active' => '1', 'password' => 'test-clerk',
        ])->assertRedirect();
        $this->seeInDatabase('users', ['username' => 'clerk', 'role_id' => 4, 'active' => 1]);
        $this->asUser(2)->get('products')->assertOK();
        $this->asUser(2)->get('admin/users')->assertStatus(403);
        $this->asUser(2)->get('admin/roles')->assertStatus(403);
        $this->asUser(2)->get('movements')->assertStatus(403);
        $this->submit('admin/roles', ['name' => 'Unauthorized'], 2)->assertStatus(403);
        $this->submit('products', $this->product, 2)->assertStatus(403);
        $this->submit('products', $this->product);
        $movement = ['product_id' => '1', 'quantity' => '5'];
        $this->submit('stock/in', $movement, 2)->assertRedirect();
        $this->submit('stock/out', $movement, 2)->assertStatus(403);
        $this->seeInDatabase('products', ['quantity' => 5]);
        $this->submit('admin/roles/4', ['name' => 'Receiving', 'permissions' => ['view']]);
        $this->submit('stock/in', $movement, 2)->assertStatus(403);
        $this->submit('admin/roles/4/delete', []);
        $this->seeInDatabase('roles', ['id' => 4]);
        $this->submit('admin/users/2', ['username' => 'clerk', 'name' => 'Stock Clerk', 'role_id' => '4']);
        $this->asUser(2)->get('products')->assertRedirect();
    }

    public function testRootIsProtected(): void
    {
        $this->submit('admin/roles/1', ['name' => 'Edited']);
        $this->submit('admin/roles', ['name' => 'Fake', 'permissions' => ['view', 'superadmin']]);
        $this->submit('admin/users/1', ['username' => 'changed', 'name' => 'Changed', 'role_id' => '2']);
        $this->submit('admin/users', ['username' => 'other', 'name' => 'Other', 'role_id' => '1', 'password' => 'test-other']);
        $this->seeInDatabase('roles', ['name' => 'Superadmin', 'is_superadmin' => 1]);
        $this->dontSeeInDatabase('roles', ['name' => 'Fake']);
        $this->seeInDatabase('users', ['username' => 'admin', 'active' => 1, 'role_id' => 1]);
        $this->assertSame(1, $this->db->table('users')->countAllResults());
    }

    public function testStockBalancesAndHistory(): void
    {
        $this->submit('products', $this->product + ['quantity' => 100]);
        $this->seeInDatabase('products', ['sku' => 'A-1', 'quantity' => 0]);
        $this->submit('stock/in', ['product_id' => '1', 'quantity' => '10']);
        $this->submit('stock/out', ['product_id' => '1', 'quantity' => '8', 'note' => 'Order 321']);
        $this->submit('stock/out', ['product_id' => '1', 'quantity' => '3']);
        $this->submit('stock/in', ['product_id' => '1', 'quantity' => '-7']);
        $this->submit('products/1/archive', ['action' => 'archive']);
        $this->seeInDatabase('products', ['quantity' => 2, 'archived' => 0]);
        $this->seeInDatabase('movements', ['change_qty' => -8, 'balance' => 2, 'user_id' => 1]);
        $this->assertSame(2, $this->db->table('movements')->countAllResults());
        $this->asUser()->get('products?status=low&q=Adapter')->assertSee('Adapter');
        $this->asUser()->get('movements?q=321')->assertSee('Order 321');
        $this->asUser()->get('/')->assertSee('25.00');
        $this->submit('stock/out', ['product_id' => '1', 'quantity' => '2']);
        $this->submit('products/1/archive', ['action' => 'archive']);
        $this->submit('stock/in', ['product_id' => '1', 'quantity' => '1']);
        $this->seeInDatabase('products', ['quantity' => 0, 'archived' => 1]);
        $this->submit('products/1/archive', ['action' => 'restore']);
        $this->seeInDatabase('products', ['quantity' => 0, 'archived' => 0]);
    }
}
