<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    /**
     * Test Catalog renders properly.
     */
    public function test_catalog_page_loads_with_products_and_categories(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Abdy Market');
        $response->assertSee('Organic Gala Apples');
    }

    /**
     * Test Language switching.
     */
    public function test_language_switcher_changes_locale(): void
    {
        $response = $this->get('/language/tk');
        $response->assertRedirect();
        $response->assertSessionHas('locale', 'tk');

        $responseRu = $this->get('/language/ru');
        $responseRu->assertRedirect();
        $responseRu->assertSessionHas('locale', 'ru');
    }

    /**
     * Test User Registration and Login.
     */
    public function test_user_can_register_and_login(): void
    {
        $regResponse = $this->post('/register', [
            'name' => 'Test User',
            'email' => 'newuser@gmail.com',
            'password' => 'secret123',
            'password_confirmation' => 'secret123',
        ]);

        $regResponse->assertRedirect('/');
        $this->assertAuthenticated();

        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();

        $loginResponse = $this->post('/login', [
            'email' => 'newuser@gmail.com',
            'password' => 'secret123',
        ]);

        $loginResponse->assertRedirect('/');
        $this->assertAuthenticated();
    }

    /**
     * Test 6-digit confirmation code password reset.
     */
    public function test_password_reset_flow_with_6_digit_code(): void
    {
        $user = User::factory()->create([
            'email' => 'resetme@gmail.com',
            'password' => bcrypt('oldpassword'),
        ]);

        // Request reset code
        $resp = $this->post('/forgot-password', [
            'email' => 'resetme@gmail.com',
        ]);
        $resp->assertRedirect('/reset-password');

        $user->refresh();
        $this->assertNotNull($user->reset_code);
        $this->assertEquals(6, strlen($user->reset_code));

        // Submit code and new password — controller auto-logs in and redirects to home
        $resetResp = $this->post('/reset-password', [
            'email' => 'resetme@gmail.com',
            'code' => $user->reset_code,
            'password' => 'brandnewpass123',
            'password_confirmation' => 'brandnewpass123',
        ]);

        // Auto-login → redirects to home (or intended URL)
        $resetResp->assertRedirect('/');
        $this->assertAuthenticated();

        // Also verify new password works directly
        $user->refresh();
        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('brandnewpass123', $user->password));
    }

    /**
     * Test Cart operations: add, update, remove, clear.
     */
    public function test_cart_operations(): void
    {
        $product = Product::first();

        // 1. Add to cart
        $addResp = $this->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);
        $addResp->assertSessionHas('cart');
        $this->assertEquals(2, session('cart')[$product->id]['quantity']);

        // 2. View cart
        $viewResp = $this->get('/cart');
        $viewResp->assertStatus(200);
        $viewResp->assertSee($product->name);

        // 3. Update quantity
        $this->post('/cart/update', [
            'product_id' => $product->id,
            'quantity' => 5,
        ]);
        $this->assertEquals(5, session('cart')[$product->id]['quantity']);

        // 4. Remove item
        $this->post('/cart/remove', [
            'product_id' => $product->id,
        ]);
        $this->assertArrayNotHasKey($product->id, session('cart', []));
    }

    /**
     * Test Order Checkout creates Order and OrderItems.
     */
    public function test_order_checkout_creates_order_and_items(): void
    {
        $user = User::factory()->create();
        $product = Product::first();

        // Put item in cart (as authenticated user)
        $this->actingAs($user)->post('/cart/add', [
            'product_id' => $product->id,
            'quantity' => 3,
        ]);

        // Checkout
        $checkoutResp = $this->actingAs($user)->post('/order/checkout', [
            'name' => 'Aman Batyrow',
            'phone' => '+993 65 998877',
            'delivery_address' => 'Aşgabat, 10 ýyl abadançylyk köçesi',
            'payment_method' => 'cash',
            'notes' => 'Ring bell twice',
        ]);

        $checkoutResp->assertRedirect();
        $this->assertDatabaseHas('orders', [
            'name' => 'Aman Batyrow',
            'phone' => '+993 65 998877',
            'status' => 'pending',
        ]);

        $order = Order::where('name', 'Aman Batyrow')->first();
        $this->assertNotNull($order);
        $this->assertCount(1, $order->items);
        $this->assertEquals(3, $order->items->first()->quantity);

        // Cart should be cleared
        $this->assertEmpty(session('cart', []));

        // View order details
        $this->get("/orders/{$order->id}")
            ->assertStatus(200)
            ->assertSee('Aman Batyrow')
            ->assertSee($product->name);
    }

    /**
     * Test Admin Product CRUD.
     */
    public function test_admin_product_crud(): void
    {
        $category = Category::first();

        // 1. Create product
        $storeResp = $this->post('/admin/products', [
            'name' => 'Super Fresh Mangoes',
            'category_id' => $category->id,
            'price' => 35.00,
            'stock' => 20,
            'unit' => 'kg',
            'description' => 'Sweet tropical mangoes',
        ]);
        $storeResp->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', ['name' => 'Super Fresh Mangoes']);

        $product = Product::where('name', 'Super Fresh Mangoes')->first();

        // 2. Edit product
        $this->get("/admin/products/{$product->id}/edit")->assertStatus(200);

        // 3. Update product
        $this->put("/admin/products/{$product->id}", [
            'name' => 'Super Fresh Mangoes Updated',
            'category_id' => $category->id,
            'price' => 39.50,
            'stock' => 15,
            'unit' => 'kg',
            'description' => 'Updated sweet mangoes',
        ])->assertRedirect('/admin/products');
        $this->assertDatabaseHas('products', ['name' => 'Super Fresh Mangoes Updated']);

        // 4. Delete product
        $this->delete("/admin/products/{$product->id}")->assertRedirect('/admin/products');
        $this->assertDatabaseMissing('products', ['id' => $product->id]);
    }
}

