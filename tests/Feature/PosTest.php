<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_redirects_to_dashboard(): void
    {
        $user = User::factory()->create(['password' => bcrypt('password')]);
        $res = $this->post('/login', ['email' => $user->email, 'password' => 'password']);
        $res->assertRedirect('/dashboard');
    }

    public function test_dashboard_loads(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/dashboard')->assertOk();
    }

    public function test_pos_page_loads(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/pos')->assertOk();
    }

    public function test_checkout_creates_transaction(): void
    {
        $user = User::factory()->create();
        \App\Models\Setting::set('store_name', 'Test');
        $cat = \App\Models\Category::create(['name' => 'Test']);
        $product = Product::create([
            'name' => 'Test', 'sku' => 'T-1', 'price' => 10000, 'cost' => 7000,
            'stock' => 10, 'unit' => 'pcs', 'category_id' => $cat->id, 'is_active' => true,
        ]);

        $res = $this->actingAs($user)->postJson('/pos', [
            'items' => [['product_id' => $product->id, 'qty' => 2]],
            'paid' => 20000,
            'payment_method' => 'cash',
        ]);

        $res->assertJson(['success' => true]);
        $this->assertEquals(1, Transaction::count());
        $this->assertEquals(8, $product->fresh()->stock);
        $trx = Transaction::first();
        $this->assertEquals(20000, $trx->total);
        $this->assertEquals(6000, $trx->profit);
    }

    public function test_history_and_report_pages(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/transactions')->assertOk();
        $this->actingAs($user)->get('/reports')->assertOk();
        $this->actingAs($user)->get('/products')->assertOk();
        $this->actingAs($user)->get('/settings')->assertOk();
    }
}
