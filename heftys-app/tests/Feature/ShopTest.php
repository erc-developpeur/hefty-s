<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShopTest extends TestCase
{
    use RefreshDatabase;

    private Product $burger;

    protected function setUp(): void
    {
        parent::setUp();

        $category = Category::create(['name' => 'Burgers', 'slug' => 'burgers', 'position' => 0]);

        $this->burger = $category->products()->create([
            'name' => 'Test Burger',
            'slug' => 'test-burger',
            'price' => 1000,
            'is_featured' => true,
        ]);
    }

    public function test_public_pages_load(): void
    {
        $this->get('/')->assertOk()->assertSee('Test Burger');
        $this->get('/carte')->assertOk()->assertSee('Test Burger');
        $this->get('/carte/test-burger')->assertOk()->assertSee('10,00 €');
        $this->get('/restaurants')->assertOk();
    }

    public function test_fake_site_banner_is_on_every_layout(): void
    {
        $this->get('/')->assertSee('Site fictif');

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin')->assertSee('Site fictif');
    }

    public function test_menu_search_filters_products(): void
    {
        $this->get('/carte?q=inexistant')->assertOk()->assertDontSee('Test Burger')->assertSee('Aucun résultat');
    }

    public function test_guest_can_order_and_price_comes_from_database(): void
    {
        $this->post(route('cart.add', $this->burger), ['quantity' => 2]);

        $response = $this->post(route('checkout.store'), [
            'customer_name' => 'Jean',
            'customer_email' => 'jean@example.com',
            'customer_phone' => '0600000000',
            'mode' => 'emporter',
            'pickup_time' => '12:00',
            'total' => 1, // tentative de triche : doit être ignorée
        ]);

        $order = Order::first();
        $response->assertRedirect(route('checkout.show', $order));

        $this->assertSame(2000, $order->total);
        $this->assertSame(2, $order->items->first()->quantity);
        $this->get(route('checkout.show', $order))->assertOk()->assertSee($order->reference);
    }

    public function test_delivery_requires_address_and_adds_fee(): void
    {
        $this->post(route('cart.add', $this->burger));

        $data = [
            'customer_name' => 'Jean',
            'customer_email' => 'jean@example.com',
            'customer_phone' => '0600000000',
            'mode' => 'livraison',
            'pickup_time' => '19:00',
        ];

        $this->post(route('checkout.store'), $data)->assertSessionHasErrors('address');

        $this->post(route('checkout.store'), $data + ['address' => '1 rue Test']);
        $this->assertSame(1000 + config('heftys.delivery_fee'), Order::first()->total);
    }

    public function test_logged_in_customer_earns_loyalty_points(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)->post(route('cart.add', $this->burger), ['quantity' => 3]);
        $this->actingAs($user)->post(route('checkout.store'), [
            'customer_name' => $user->name,
            'customer_email' => $user->email,
            'customer_phone' => '0600000000',
            'mode' => 'emporter',
            'pickup_time' => '12:00',
        ]);

        $this->assertSame(30, $user->fresh()->loyalty_points);
    }

    public function test_unavailable_product_cannot_be_added(): void
    {
        $this->burger->update(['is_available' => false]);

        $this->post(route('cart.add', $this->burger))->assertSessionHas('error');
        $this->get(route('checkout.create'))->assertRedirect(route('menu.index'));
    }

    public function test_someone_else_cannot_see_an_order(): void
    {
        $order = Order::create([
            'reference' => 'HF-SECRET',
            'customer_name' => 'A',
            'customer_email' => 'a@example.com',
            'customer_phone' => '06',
            'mode' => 'emporter',
            'pickup_time' => '12:00',
            'total' => 1000,
        ]);

        $this->get(route('checkout.show', $order))->assertForbidden();
    }

    public function test_admin_area_is_protected(): void
    {
        $this->get('/admin')->assertRedirect(route('login'));

        $customer = User::factory()->create();
        $this->actingAs($customer)->get('/admin')->assertForbidden();

        $admin = User::factory()->create(['is_admin' => true]);
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_admin_can_create_a_product(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)->post(route('admin.products.store'), [
            'category_id' => $this->burger->category_id,
            'name' => 'Mega Hefty',
            'price' => '13,50',
            'is_available' => '1',
        ])->assertRedirect(route('admin.products.index'));

        $this->assertDatabaseHas('products', ['slug' => 'mega-hefty', 'price' => 1350]);
    }
}
