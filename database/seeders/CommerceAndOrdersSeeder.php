<?php

namespace Database\Seeders;

use App\Models\Address;
use App\Models\Book;
use App\Models\Coupon;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Review;
use App\Models\ShippingZone;
use App\Models\User;
use Illuminate\Database\Seeder;

class CommerceAndOrdersSeeder extends Seeder
{
    public function run(): void
    {
        $valley = ShippingZone::updateOrCreate(
            ['slug' => 'kathmandu-valley'],
            [
                'name_ne' => 'काठमाडौं उपत्यका',
                'name_en' => 'Kathmandu Valley',
                'districts' => ['Kathmandu', 'Lalitpur', 'Bhaktapur'],
                'base_rate' => 80,
                'free_shipping_threshold' => 1500,
                'estimated_days' => '1-2 days',
                'is_active' => true,
            ]
        );

        $outside = ShippingZone::updateOrCreate(
            ['slug' => 'outside-valley'],
            [
                'name_ne' => 'उपत्यका बाहिर (देशभर)',
                'name_en' => 'Outside Valley (Nationwide)',
                'districts' => [
                    'Kaski', 'Chitwan', 'Morang', 'Sunsari', 'Jhapa', 'Rupandehi', 'Banke', 'Kailali',
                    'Kavrepalanchok', 'Makwanpur', 'Dang', 'Dhanusha', 'Parsa', 'Palpa', 'Ilam', 'Gorkha',
                ],
                'base_rate' => 150,
                'free_shipping_threshold' => 2000,
                'estimated_days' => '2-5 days',
                'is_active' => true,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'NAMASTE10'],
            [
                'description' => '10% welcome discount on Nepali books',
                'type' => 'percentage',
                'value' => 10,
                'min_order_amount' => 500,
                'max_discount' => 500,
                'usage_limit' => 500,
                'is_active' => true,
            ]
        );

        Coupon::updateOrCreate(
            ['code' => 'PUSTAK200'],
            [
                'description' => 'NPR 200 flat off on orders above NPR 1,000',
                'type' => 'fixed',
                'value' => 200,
                'min_order_amount' => 1000,
                'usage_limit' => 250,
                'is_active' => true,
            ]
        );

        $customer = User::where('email', 'reader@pustaksansar.com.np')->first();
        $books = Book::with('formats')->take(12)->get();

        if ($customer) {
            Address::updateOrCreate(
                ['user_id' => $customer->id, 'label' => 'Home'],
                [
                    'full_name' => $customer->name,
                    'phone' => '9841234567',
                    'province' => 'Bagmati',
                    'district' => 'Kathmandu',
                    'municipality' => 'Kathmandu Metropolitan City',
                    'ward_no' => '31',
                    'street_address' => 'New Baneshwor, Shankhamul Marg',
                    'landmark' => 'Near Everest Bank',
                    'is_default' => true,
                ]
            );
        }

        $sampleOrders = [
            ['PS-20261201-A101', 'cod', 'pending', 'pending', $valley, 'Kathmandu', 0, 2],
            ['PS-20261129-B204', 'esewa', 'paid', 'delivered', $valley, 'Lalitpur', 1, 3],
            ['PS-20261130-C309', 'khalti', 'paid', 'shipped', $outside, 'Kaski', 2, 1],
            ['PS-20261202-D412', 'bank_transfer', 'pending', 'confirmed', $outside, 'Chitwan', 3, 2],
            ['PS-20261125-E518', 'esewa', 'paid', 'delivered', $valley, 'Bhaktapur', 4, 2],
        ];

        foreach ($sampleOrders as $idx => [$orderNo, $method, $payStatus, $status, $zone, $district, $bookOffset, $qty]) {
            $book = $books[$bookOffset % $books->count()];
            $format = $book->formats->first();
            if (! $format) {
                continue;
            }
            $subtotal = $format->effective_price * $qty;
            $shipping = $zone->calculateShipping($subtotal);
            $total = $subtotal + $shipping;

            $order = Order::updateOrCreate(
                ['order_number' => $orderNo],
                [
                    'user_id' => $customer?->id,
                    'shipping_zone_id' => $zone->id,
                    'customer_name' => $customer?->name ?? 'Aarav Sharma',
                    'customer_email' => $customer?->email ?? 'reader@pustaksansar.com.np',
                    'customer_phone' => '9841234567',
                    'shipping_address' => [
                        'full_name' => $customer?->name ?? 'Aarav Sharma',
                        'phone' => '9841234567',
                        'province' => $district === 'Kaski' ? 'Gandaki' : 'Bagmati',
                        'district' => $district,
                        'municipality' => $district === 'Kaski' ? 'Pokhara Metropolitan' : "{$district} Sub/Metro",
                        'ward_no' => '10',
                        'street_address' => 'Lakeside / Heritage Chowk',
                    ],
                    'subtotal' => $subtotal,
                    'discount_amount' => 0,
                    'shipping_cost' => $shipping,
                    'total' => $total,
                    'payment_method' => $method,
                    'payment_status' => $payStatus,
                    'status' => $status,
                    'tracking_code' => 'TRK-' . (10000 + $idx),
                    'confirmed_at' => now()->subDays(5 - $idx),
                    'shipped_at' => in_array($status, ['shipped', 'delivered']) ? now()->subDays(3 - min($idx, 2)) : null,
                    'delivered_at' => $status === 'delivered' ? now()->subDay() : null,
                ]
            );

            OrderItem::updateOrCreate(
                ['order_id' => $order->id, 'book_format_id' => $format->id],
                [
                    'book_id' => $book->id,
                    'title_snapshot' => $book->title_ne,
                    'format_snapshot' => $format->format,
                    'sku_snapshot' => $format->sku,
                    'quantity' => $qty,
                    'unit_price' => $format->effective_price,
                    'total_price' => $subtotal,
                ]
            );

            Payment::updateOrCreate(
                ['order_id' => $order->id],
                [
                    'gateway' => $method,
                    'transaction_id' => $payStatus === 'paid' ? strtoupper($method) . '-' . (880000 + $idx) : null,
                    'reference_id' => $orderNo,
                    'amount' => $total,
                    'status' => $payStatus === 'paid' ? 'verified' : 'pending',
                    'verified_at' => $payStatus === 'paid' ? now()->subDays(2) : null,
                ]
            );
        }

        if ($customer) {
            foreach ($books->take(6) as $idx => $book) {
                Review::updateOrCreate(
                    ['book_id' => $book->id, 'user_id' => $customer->id],
                    [
                        'rating' => $idx % 2 === 0 ? 5 : 4,
                        'title' => 'पठनीय र मन छुने कृति',
                        'comment' => 'भाषा सरल, छपाइ गुणस्तरीय र पुस्तक संसारको प्याकेजिङ अत्यन्त राम्रो छ।',
                        'is_verified_purchase' => true,
                        'status' => 'approved',
                    ]
                );
            }
        }
    }
}
