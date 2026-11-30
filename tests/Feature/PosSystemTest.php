<?php

namespace Tests\Feature;

use App\Models\Capital;
use App\Models\Customer;
use App\Models\Expense;
use App\Models\Product;
use App\Models\RawMaterial;
use App\Models\RawMaterialOrder;
use App\Models\Supplier;
use App\Models\Transaction;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PosSystemTest extends TestCase
{
    use RefreshDatabase;

    protected User $owner;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        $this->owner = User::where('role', 'owner')->firstOrFail();
    }

    public function test_guest_is_redirected_to_login_and_invalid_login_rejected(): void
    {
        $this->get('/')->assertRedirect('/login');

        $this->from('/login')->post('/login', [
            'username' => 'salah_user',
            'password' => '2803',
        ])->assertRedirect('/login')
          ->assertSessionHasErrors('username')
          ->assertSessionHasInput('username', 'salah_user');

        $this->from('/login')->post('/login', [
            'username' => 'admin',
            'password' => 'salah_password',
        ])->assertRedirect('/login')
          ->assertSessionHasErrors('password')
          ->assertSessionHasInput('username', 'admin');

        $this->post('/login', [
            'username' => 'admin',
            'password' => '2803',
        ])->assertRedirect('/');
    }

    public function test_change_password_and_reset_password_flows(): void
    {
        // 1. Reset password (guest) with wrong recovery code keeps username
        $this->from('/lupa-password')->post('/lupa-password', [
            'username' => 'admin',
            'recovery_code' => '999999',
            'password' => '5555',
            'password_confirmation' => '5555',
        ])->assertRedirect('/lupa-password')
          ->assertSessionHasErrors('recovery_code')
          ->assertSessionHasInput('username', 'admin');

        // 2. Reset password succeeds with valid recovery code (123456)
        $this->post('/lupa-password', [
            'username' => 'admin',
            'recovery_code' => '123456',
            'password' => '5555',
            'password_confirmation' => '5555',
        ])->assertRedirect('/login');

        $this->post('/login', [
            'username' => 'admin',
            'password' => '5555',
        ])->assertRedirect('/');

        // 3. Change password while authenticated
        $this->get('/akun/password')->assertStatus(200);

        $this->from('/akun/password')->put('/akun/password', [
            'current_password' => 'salah',
            'password' => '2803',
            'password_confirmation' => '2803',
        ])->assertRedirect('/akun/password')
          ->assertSessionHasErrors('current_password');

        $this->put('/akun/password', [
            'current_password' => '5555',
            'password' => '2803',
            'password_confirmation' => '2803',
        ])->assertRedirect('/akun/password')
          ->assertSessionHas('success');
    }

    public function test_cash_sale_checkout_flow(): void
    {
        $this->actingAs($this->owner);
        $product = Product::first();
        $initialStock = $product->stock;

        $response = $this->postJson('/kasir/checkout', [
            'items' => [
                ['id' => $product->id, 'quantity' => 5],
            ],
            'payment_type' => 'cash',
            'discount' => 5000,
            'cash_amount' => 50000,
        ]);

        $response->assertStatus(200);
        $response->assertJson(['success' => true]);

        $product->refresh();
        $this->assertEquals($initialStock - 5, $product->stock);

        $tx = Transaction::latest('id')->first();
        $this->assertEquals('paid', $tx->payment_status);
        $this->assertEquals('cash', $tx->payment_type);
        $this->assertEquals(0, $tx->balance_due);
    }

    public function test_piutang_bon_checkout_and_settlement_flow(): void
    {
        $this->actingAs($this->owner);
        $customer = Customer::first();
        $initialDebt = (float) $customer->current_debt;
        $product = Product::where('name', 'Tahu Goreng')->firstOrFail();

        $this->postJson('/kasir/checkout', [
            'items' => [
                ['id' => $product->id, 'quantity' => 10],
            ],
            'payment_type' => 'piutang',
            'customer_id' => $customer->id,
            'discount' => 0,
            'due_date' => now()->addDays(7)->format('Y-m-d'),
        ])->assertStatus(200)->assertJson(['success' => true]);

        $customer->refresh();
        $this->assertEquals($initialDebt + ($product->price * 10), (float) $customer->current_debt);

        $payAmount = 200000;
        $this->post('/piutang/pay', [
            'customer_id' => $customer->id,
            'amount_paid' => $payAmount,
            'payment_method' => 'cash',
            'payment_date' => now()->format('Y-m-d'),
            'notes' => 'Cicilan tunai',
        ])->assertRedirect('/piutang');

        $customer->refresh();
        $this->assertEquals($initialDebt + ($product->price * 10) - $payAmount, (float) $customer->current_debt);
    }

    public function test_capital_and_expense_crud(): void
    {
        $this->actingAs($this->owner);

        $this->post('/modal', [
            'capital_date' => now()->format('Y-m-d'),
            'amount' => 2500000,
            'type' => 'setoran',
            'description' => 'Setoran modal kedelai',
        ])->assertRedirect('/modal');

        $this->assertDatabaseHas('capitals', ['description' => 'Setoran modal kedelai']);

        $this->post('/pengeluaran', [
            'expense_date' => now()->format('Y-m-d'),
            'category' => 'Kayu Bakar / Gas Boiler',
            'title' => 'Kayu bakar 3 kubik',
            'amount' => 1050000,
            'supplier' => 'Supplier Kayu Bakar Pak Herman',
        ])->assertRedirect('/pengeluaran');

        $this->assertDatabaseHas('expenses', ['title' => 'Kayu bakar 3 kubik']);
    }

    public function test_product_and_customer_deletion_guards(): void
    {
        $this->actingAs($this->owner);

        // Product used in transaction_items cannot be deleted
        $usedProduct = Product::has('transactionItems')->firstOrFail();
        $this->delete('/produk/' . $usedProduct->id)->assertRedirect('/produk')->assertSessionHas('error');
        $this->assertDatabaseHas('products', ['id' => $usedProduct->id]);

        // Customer with active debt cannot be deleted
        $debtor = Customer::where('current_debt', '>', 0)->firstOrFail();
        $this->delete('/pelanggan/' . $debtor->id)->assertRedirect('/pelanggan')->assertSessionHas('error');
        $this->assertDatabaseHas('customers', ['id' => $debtor->id]);
    }

    public function test_raw_material_order_and_receive_updates_stock_and_expense(): void
    {
        $this->actingAs($this->owner);
        $material = RawMaterial::firstOrFail();
        $supplier = Supplier::firstOrFail();
        $initialStock = (float) $material->stock;

        $this->post('/bahan-baku/orders', [
            'order_date' => now()->format('Y-m-d'),
            'supplier_id' => $supplier->id,
            'raw_material_id' => $material->id,
            'material_name' => $material->name,
            'quantity' => 5,
            'unit' => $material->unit,
            'estimated_cost' => 3100000,
        ])->assertRedirect('/bahan-baku');

        $order = RawMaterialOrder::latest('id')->firstOrFail();
        $this->assertEquals('dipesan', $order->status);

        $this->patch('/bahan-baku/orders/' . $order->id . '/status', [
            'status' => 'diterima',
            'record_expense' => 1,
        ])->assertRedirect('/bahan-baku');

        $material->refresh();
        $this->assertEquals($initialStock + 5, (float) $material->stock);
        $this->assertDatabaseHas('expenses', ['amount' => 3100000]);

        // Test Supplier CRUD (Update & Destroy)
        $newSup = Supplier::create([
            'name' => 'Supplier Kayu Baru',
            'phone' => '08123456789',
            'material_type' => 'Kayu Bakar',
            'is_active' => true,
        ]);

        $this->put('/bahan-baku/suppliers/' . $newSup->id, [
            'name' => 'Supplier Kayu Mahoni',
            'phone' => '08987654321',
            'material_type' => 'Kayu Bakar Kering',
            'address' => 'Desa Rancamanyar',
        ])->assertRedirect('/bahan-baku');

        $this->assertDatabaseHas('suppliers', [
            'id' => $newSup->id,
            'name' => 'Supplier Kayu Mahoni',
        ]);

        $this->delete('/bahan-baku/suppliers/' . $newSup->id)
            ->assertRedirect('/bahan-baku');

        $this->assertDatabaseMissing('suppliers', [
            'id' => $newSup->id,
        ]);
    }

    public function test_reports_and_printable_outputs(): void
    {
        $this->actingAs($this->owner);

        $tx = Transaction::firstOrFail();
        $this->get('/kasir/nota/' . $tx->id)->assertStatus(200)->assertSee('TAHU TEMPE MANG ODOY');

        $this->get('/laporan?tab=penjualan')->assertStatus(200);
        $this->get('/laporan?tab=pengeluaran')->assertStatus(200);
        $this->get('/laporan?tab=piutang')->assertStatus(200);

        $this->get('/laporan/print?type=penjualan')->assertStatus(200)->assertSee('PABRIK TAHU TEMPE MANG ODOY');
        $this->get('/laporan/print?type=pengeluaran')->assertStatus(200);
        $this->get('/laporan/print?type=piutang')->assertStatus(200);
    }

    public function test_seeded_products_are_only_three_and_support_photo_upload(): void
    {
        $this->actingAs($this->owner);
        Storage::fake('public');

        $names = Product::orderBy('id')->pluck('name')->all();
        $this->assertEquals(['Tahu Goreng', 'Tempe Plastik', 'Tempe Daun Pisang'], $names);

        $product = Product::where('name', 'Tahu Goreng')->firstOrFail();
        $file = UploadedFile::fake()->create('tahu-goreng.jpg', 120, 'image/jpeg');

        $this->put('/produk/' . $product->id, [
            'code' => $product->code,
            'name' => $product->name,
            'category_id' => $product->category_id,
            'unit' => $product->unit,
            'price' => $product->price,
            'cost_price' => $product->cost_price,
            'stock' => $product->stock,
            'image' => $file,
        ])->assertRedirect('/produk');

        $product->refresh();
        $this->assertNotNull($product->image_path);
        Storage::disk('public')->assertExists($product->image_path);
    }
}
