<?php

namespace Tests\Feature;

use App\Models\Book;
use App\Models\BookFormat;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\ShippingZone;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class CartAndCheckoutTest extends TestCase
{
    use RefreshDatabase;

    private Book $book;
    private BookFormat $format;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'Admin']);
        Role::firstOrCreate(['name' => 'Customer']);

        ShippingZone::create([
            'name_ne' => 'काठमाडौं उपत्यका',
            'name_en' => 'Kathmandu Valley',
            'slug' => 'kathmandu-valley',
            'districts' => ['Kathmandu', 'Lalitpur', 'Bhaktapur'],
            'base_rate' => 80,
            'free_shipping_threshold' => 1500,
            'estimated_days' => '1-2 days',
            'is_active' => true,
        ]);

        ShippingZone::create([
            'name_ne' => 'उपत्यका बाहिर',
            'name_en' => 'Outside Valley',
            'slug' => 'outside-valley',
            'districts' => ['Kaski', 'Chitwan'],
            'base_rate' => 150,
            'free_shipping_threshold' => 2000,
            'estimated_days' => '2-5 days',
            'is_active' => true,
        ]);

        $this->book = Book::create([
            'title_ne' => 'सगरमाथाको छाया',
            'title_en' => 'Shadow of Sagarmatha',
            'slug' => 'shadow-of-sagarmatha',
            'language' => 'Nepali',
            'status' => 'published',
            'published_at' => now(),
        ]);

        $this->format = BookFormat::create([
            'book_id' => $this->book->id,
            'format' => 'paperback',
            'sku' => 'PS-TEST-01',
            'price' => 500,
            'stock' => 20,
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'NAMASTE10',
            'type' => 'percentage',
            'value' => 10,
            'min_order_amount' => 400,
            'is_active' => true,
        ]);
    }

    public function test_cart_add_update_coupon_and_cod_checkout(): void
    {
        $this->post(route('cart.add'), [
            'book_format_id' => $this->format->id,
            'quantity' => 2,
        ])->assertRedirect();

        $this->get(route('cart.index'))
            ->assertOk()
            ->assertSee('सगरमाथाको छाया');

        $this->post(route('cart.coupon.apply'), ['code' => 'NAMASTE10'])
            ->assertRedirect();

        // Subtotal = 1000, Discount = 100, Shipping (Kathmandu) = 80 -> Total = 980
        $response = $this->post(route('checkout.store'), [
            'full_name' => 'Sita Gurung',
            'email' => 'sita@example.com',
            'phone' => '9841000111',
            'district' => 'Kathmandu',
            'municipality' => 'Kathmandu Metropolitan',
            'street_address' => 'Bagbazar-28',
            'payment_method' => 'cod',
        ]);

        $order = Order::first();
        $this->assertNotNull($order);
        $this->assertSame(1000.0, $order->subtotal);
        $this->assertSame(100.0, $order->discount_amount);
        $this->assertSame(80.0, $order->shipping_cost);
        $this->assertSame(980.0, $order->total);
        $this->assertSame('confirmed', $order->status);

        $response->assertRedirect(route('orders.confirmation', $order));
        $this->assertSame(18, $this->format->fresh()->stock);

        // Printable invoice download works
        $this->get(route('orders.invoice', $order))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_esewa_and_khalti_sandbox_verification(): void
    {
        config(['pustaksansar.payments.sandbox_simulate' => true]);

        // eSewa order
        $this->post(route('cart.add'), ['book_format_id' => $this->format->id, 'quantity' => 1]);
        $this->post(route('checkout.store'), [
            'full_name' => 'Ram Thapa',
            'email' => 'ram@example.com',
            'phone' => '9851000222',
            'district' => 'Kaski',
            'municipality' => 'Pokhara',
            'street_address' => 'Lakeside',
            'payment_method' => 'esewa',
        ]);

        $esewaOrder = Order::latest('id')->first();
        $this->post(route('payment.esewa.callback', $esewaOrder), [
            'simulated' => 1,
            'transaction_code' => 'ESEWA-TXN-99',
        ])->assertRedirect(route('orders.confirmation', $esewaOrder));

        $this->assertSame('paid', $esewaOrder->fresh()->payment_status);
        $this->assertSame('ESEWA-TXN-99', $esewaOrder->fresh()->latestPayment->transaction_id);

        // Khalti order
        $this->post(route('cart.add'), ['book_format_id' => $this->format->id, 'quantity' => 1]);
        $this->post(route('checkout.store'), [
            'full_name' => 'Gita Rai',
            'email' => 'gita@example.com',
            'phone' => '9801000333',
            'district' => 'Kathmandu',
            'municipality' => 'Kathmandu',
            'street_address' => 'Patan',
            'payment_method' => 'khalti',
        ]);

        $khaltiOrder = Order::latest('id')->first();
        $this->post(route('payment.khalti.callback', $khaltiOrder), [
            'simulated' => 1,
            'pidx' => 'PIDX-TEST-123',
            'transaction_id' => 'KHL-TXN-88',
        ])->assertRedirect(route('orders.confirmation', $khaltiOrder));

        $this->assertSame('paid', $khaltiOrder->fresh()->payment_status);
        $this->assertSame('KHL-TXN-88', $khaltiOrder->fresh()->latestPayment->transaction_id);
    }

    public function test_admin_routes_require_admin_or_editor_role(): void
    {
        $customer = User::factory()->create();
        $customer->assignRole('Customer');

        $this->actingAs($customer)->get('/admin')->assertForbidden();

        $admin = User::factory()->create();
        $admin->assignRole('Admin');

        $this->actingAs($admin)->get('/admin')->assertOk();

        // Admin can create a new Admin user with password and update password
        $this->actingAs($admin)->post(route('admin.users.store'), [
            'name' => 'Second Admin',
            'email' => 'admin2@pustaksansar.com.np',
            'phone' => '9851009999',
            'password' => 'StrongPass@2026',
            'password_confirmation' => 'StrongPass@2026',
            'role' => 'Admin',
        ])->assertRedirect();

        $secondAdmin = User::where('email', 'admin2@pustaksansar.com.np')->firstOrFail();
        $this->assertTrue($secondAdmin->hasRole('Admin'));

        $this->actingAs($admin)->patch(route('admin.users.password', $secondAdmin), [
            'password' => 'UpdatedPass@2026',
        ])->assertRedirect();

        $this->post('/logout');
        $this->post('/login', [
            'email' => 'admin2@pustaksansar.com.np',
            'password' => 'UpdatedPass@2026',
        ])->assertRedirect(route('admin.dashboard', absolute: false));

        // Admin can change their own password in Settings
        $this->get(route('admin.settings.index'))->assertOk()->assertSee('Change Password');

        $this->patch(route('admin.settings.password'), [
            'current_password' => 'WrongPassword',
            'password' => 'NewAdminPass@2026',
            'password_confirmation' => 'NewAdminPass@2026',
        ])->assertSessionHasErrors('current_password');

        $this->patch(route('admin.settings.password'), [
            'current_password' => 'UpdatedPass@2026',
            'password' => 'NewAdminPass@2026',
            'password_confirmation' => 'NewAdminPass@2026',
        ])->assertSessionHasNoErrors()->assertRedirect();

        $this->assertTrue(\Illuminate\Support\Facades\Hash::check('NewAdminPass@2026', $secondAdmin->fresh()->password));
    }
}
