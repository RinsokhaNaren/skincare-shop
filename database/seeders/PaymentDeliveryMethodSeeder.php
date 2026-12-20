<?php

namespace Database\Seeders;

use App\Models\DeliveryMethod;
use App\Models\PaymentMethod;
use App\Models\PickupLocation;
use Illuminate\Database\Seeder;

class PaymentDeliveryMethodSeeder extends Seeder
{
    public function run(): void
    {
        $paymentMethods = [
            [
                'name' => 'Cash on Delivery',
                'slug' => 'cod',
                'description' => 'Pay in cash when your order arrives.',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'ABA Bank',
                'slug' => 'aba-bank',
                'description' => 'Transfer to our ABA account or scan the KHQR code, then upload your payment slip.',
                'account_name' => 'BN COSMETIC CO LTD',
                'account_number' => '000 123 456',
                'bank_name' => 'ABA Bank',
                'instructions' => 'Open your ABA Mobile app, scan the KHQR code or transfer to the account number above, then upload a screenshot of the receipt.',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'ACLEDA Bank',
                'slug' => 'acleda-bank',
                'description' => 'Transfer to our ACLEDA account, then upload your payment slip.',
                'account_name' => 'BN COSMETIC CO LTD',
                'account_number' => '0000-1234-5678-90',
                'bank_name' => 'ACLEDA Bank Plc.',
                'instructions' => 'Transfer the order total to the account above via ACLEDA ToanChet or any branch, then upload your receipt.',
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Wing',
                'slug' => 'wing',
                'description' => 'Send payment via Wing Bank app, then upload your payment slip.',
                'account_name' => 'BN COSMETIC CO LTD',
                'account_number' => '0977 000 111',
                'bank_name' => 'Wing Bank',
                'instructions' => 'Send the order total to the Wing number above, then upload a screenshot of the transaction.',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($paymentMethods as $method) {
            PaymentMethod::query()->firstOrCreate(['slug' => $method['slug']], $method);
        }

        $deliveryMethods = [
            [
                'name' => 'Phnom Penh Delivery',
                'slug' => 'phnom-penh-delivery',
                'description' => 'Same-day or next-day delivery within Phnom Penh.',
                'shipping_fee' => 1.50,
                'coverage' => 'Phnom Penh',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Provincial Delivery',
                'slug' => 'provincial-delivery',
                'description' => 'Delivered to your province via logistics partner (2-4 days).',
                'shipping_fee' => 4.00,
                'coverage' => 'Provincial',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Store Pickup',
                'slug' => 'store-pickup',
                'description' => 'Pick up your order at one of our branches, free of charge.',
                'shipping_fee' => 0,
                'coverage' => 'Phnom Penh, Siem Reap',
                'is_pickup' => true,
                'is_active' => true,
                'sort_order' => 3,
            ],
            [
                'name' => 'Express Delivery',
                'slug' => 'express-delivery',
                'description' => 'Same-day delivery within Phnom Penh for orders placed before 2pm.',
                'shipping_fee' => 3.00,
                'coverage' => 'Phnom Penh (same-day)',
                'is_active' => true,
                'sort_order' => 4,
            ],
        ];

        foreach ($deliveryMethods as $method) {
            DeliveryMethod::query()->firstOrCreate(['slug' => $method['slug']], $method);
        }

        $pickupLocations = [
            [
                'name' => 'Main Store — Phnom Penh',
                'address' => 'No. 12, Street 214, Boeung Raing',
                'city' => 'Phnom Penh',
                'phone' => '023 555 011',
                'opening_hours' => 'Mon–Sat, 8:00–18:00',
                'is_active' => true,
                'sort_order' => 1,
            ],
            [
                'name' => 'Branch — Toul Kork',
                'address' => 'No. 45, Street 315, Toul Kork',
                'city' => 'Phnom Penh',
                'phone' => '023 555 022',
                'opening_hours' => 'Mon–Sat, 9:00–19:00',
                'is_active' => true,
                'sort_order' => 2,
            ],
            [
                'name' => 'Branch — Siem Reap',
                'address' => 'No. 8, Sivutha Blvd',
                'city' => 'Siem Reap',
                'phone' => '063 555 033',
                'opening_hours' => 'Mon–Sat, 9:00–18:00',
                'is_active' => true,
                'sort_order' => 3,
            ],
        ];

        foreach ($pickupLocations as $location) {
            PickupLocation::query()->firstOrCreate(['name' => $location['name']], $location);
        }
    }
}
