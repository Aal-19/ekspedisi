<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Order::create([
            'customer_id' => 1,
            'order_number' => 'ORD-001',
            'origin' => 'Jakarta',
            'destination' => 'Surabaya',
            'sender_name' => 'Budi Santoso',
            'sender_phone' => '081234567890',
            'recipient_name' => 'Ahmad Hidayat',
            'recipient_phone' => '082345678901',
            'description' => 'Paket elektronik (smartphone)',
            'weight' => 2.5,
            'dimensions' => '30x20x15',
            'service_type' => 'regular',
            'status' => 'completed',
            'estimated_delivery' => now()->addDays(3),
            'total_cost' => 150000,
            'notes' => 'Paket elektronik'
        ]);

        \App\Models\Order::create([
            'customer_id' => 1,
            'order_number' => 'ORD-002',
            'origin' => 'Bandung',
            'destination' => 'Yogyakarta',
            'sender_name' => 'Siti Nurhaliza',
            'sender_phone' => '083456789012',
            'recipient_name' => 'Rini Wijaya',
            'recipient_phone' => '084567890123',
            'description' => 'Dokumen penting dan file desain',
            'weight' => 1.2,
            'dimensions' => '25x15x10',
            'service_type' => 'express',
            'status' => 'in_transit',
            'estimated_delivery' => now()->addDays(1),
            'total_cost' => 75000,
            'notes' => 'Dokumen penting'
        ]);

        \App\Models\Order::create([
            'customer_id' => 1,
            'order_number' => 'ORD-003',
            'origin' => 'Surabaya',
            'destination' => 'Jakarta',
            'sender_name' => 'Hendra Wijaya',
            'sender_phone' => '085678901234',
            'recipient_name' => 'Tina Susanti',
            'recipient_phone' => '086789012345',
            'description' => 'Barang pecah belah (vas dan hiasan',
            'weight' => 5.0,
            'dimensions' => '50x30x25',
            'service_type' => 'same_day',
            'status' => 'pending',
            'estimated_delivery' => now()->addDays(2),
            'total_cost' => 250000,
            'notes' => 'Barang pecah belah'
        ]);
    }
}
