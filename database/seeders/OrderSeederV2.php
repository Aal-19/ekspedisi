<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeederV2 extends Seeder
{
    public function run(): void
    {
        // Create orders with shipments for user 2 (customer)
        $order1 = \App\Models\Order::create([
            'customer_id' => 2,
            'order_number' => 'ORD-001',
            'order_date' => now()->subDays(5),
            'origin_city' => 'Jakarta',
            'destination_city' => 'Surabaya',
            'recipient_name' => 'Ahmad Hidayat',
            'recipient_address' => 'Jl. Gatot Subroto No. 789',
            'recipient_phone' => '083456789012',
            'items_description' => 'Paket elektronik (smartphone)',
            'status' => 'shipped',
            'payment_status' => 'paid',
            'total_amount' => 75000,
        ]);

        $shipment1 = \App\Models\Shipment::create([
            'order_id' => $order1->id,
            'shipment_number' => 'SHP-001',
            'shipment_date' => now()->subDays(5),
            'origin_city' => 'Jakarta',
            'destination_city' => 'Surabaya',
            'vehicle_id' => 1,
            'status' => 'in_transit',
            'total_weight' => 2.5,
            'shipping_cost' => 75000,
            'estimated_delivery' => now()->addDays(1),
        ]);

        \App\Models\ShipmentTracking::create([
            'shipment_id' => $shipment1->id,
            'status' => 'picked_up',
            'location' => 'Jakarta Distribution Center',
            'notes' => 'Paket diambil dan sedang diproses',
            'tracked_at' => now()->subDays(4),
        ]);

        \App\Models\ShipmentTracking::create([
            'shipment_id' => $shipment1->id,
            'status' => 'in_transit',
            'location' => 'Semarang Distribution Center',
            'notes' => 'Paket sedang dalam perjalanan',
            'tracked_at' => now()->subDays(2),
        ]);

        \App\Models\Payment::create([
            'shipment_id' => $shipment1->id,
            'amount' => 75000,
            'payment_method' => 'transfer',
            'payment_status' => 'completed',
            'payment_date' => now()->subDays(4),
            'payment_reference' => 'BCA-123456789',
        ]);

        // Order 2
        $order2 = \App\Models\Order::create([
            'customer_id' => 2,
            'order_number' => 'ORD-002',
            'order_date' => now()->subDays(2),
            'origin_city' => 'Bandung',
            'destination_city' => 'Yogyakarta',
            'recipient_name' => 'Rini Wijaya',
            'recipient_address' => 'Jl. Malioboro No. 100',
            'recipient_phone' => '084567890123',
            'items_description' => 'Dokumen penting dan file desain',
            'status' => 'pending',
            'payment_status' => 'paid',
            'total_amount' => 112500,
        ]);

        $shipment2 = \App\Models\Shipment::create([
            'order_id' => $order2->id,
            'shipment_number' => 'SHP-002',
            'shipment_date' => now()->subDays(2),
            'origin_city' => 'Bandung',
            'destination_city' => 'Yogyakarta',
            'vehicle_id' => 2,
            'status' => 'pending',
            'total_weight' => 1.5,
            'shipping_cost' => 112500,
            'estimated_delivery' => now()->addDays(1),
        ]);

        \App\Models\ShipmentTracking::create([
            'shipment_id' => $shipment2->id,
            'status' => 'pending',
            'location' => 'Bandung Distribution Center',
            'notes' => 'Paket dalam antrian pickup',
            'tracked_at' => now()->subDays(1),
        ]);

        \App\Models\Payment::create([
            'shipment_id' => $shipment2->id,
            'amount' => 112500,
            'payment_method' => 'transfer',
            'payment_status' => 'completed',
            'payment_date' => now()->subDays(1),
            'payment_reference' => 'BCA-987654321',
        ]);

        // Order 3
        $order3 = \App\Models\Order::create([
            'customer_id' => 2,
            'order_number' => 'ORD-003',
            'order_date' => now(),
            'origin_city' => 'Surabaya',
            'destination_city' => 'Jakarta',
            'recipient_name' => 'Tina Susanti',
            'recipient_address' => 'Jl. Braga Jakarta No. 200',
            'recipient_phone' => '085678901234',
            'items_description' => 'Barang pecah belah (vas dan hiasan)',
            'status' => 'pending',
            'payment_status' => 'unpaid',
            'total_amount' => 200000,
        ]);

        $shipment3 = \App\Models\Shipment::create([
            'order_id' => $order3->id,
            'shipment_number' => 'SHP-003',
            'shipment_date' => now(),
            'origin_city' => 'Surabaya',
            'destination_city' => 'Jakarta',
            'vehicle_id' => 3,
            'status' => 'pending',
            'total_weight' => 5.0,
            'shipping_cost' => 200000,
            'estimated_delivery' => now()->addDays(1),
        ]);

        \App\Models\ShipmentTracking::create([
            'shipment_id' => $shipment3->id,
            'status' => 'pending',
            'location' => 'Surabaya Distribution Center',
            'notes' => 'Menunggu konfirmasi pembayaran',
            'tracked_at' => now(),
        ]);

        \App\Models\Payment::create([
            'shipment_id' => $shipment3->id,
            'amount' => 200000,
            'payment_method' => 'transfer',
            'payment_status' => 'pending',
            'notes' => 'Awaiting customer payment',
        ]);
    }
}
