<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Shipment;
use App\Models\Vehicle;
use App\Models\Payment;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $userRole = auth()->user()->role;

        $stats = [
            'total_orders' => Order::count(),
            'total_shipments' => Shipment::count(),
            'active_shipments' => Shipment::whereIn('status', ['pending', 'in_transit'])->count(),
            'delivered_shipments' => Shipment::where('status', 'delivered')->count(),
            'total_vehicles' => Vehicle::count(),
            'available_vehicles' => Vehicle::where('status', 'available')->count(),
            'total_revenue' => Payment::where('payment_status', 'completed')->sum('amount'),
            'pending_payments' => Payment::where('payment_status', 'pending')->count(),
            'completed_payments' => Payment::where('payment_status', 'completed')->count(),
            'failed_payments' => Payment::where('payment_status', 'failed')->count(),
        ];

        $shipmentStatus = Shipment::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $vehicleStatus = Vehicle::selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status')
            ->toArray();

        $paymentStatus = Payment::selectRaw('payment_status, count(*) as total')
            ->groupBy('payment_status')
            ->pluck('total', 'payment_status')
            ->toArray();

        $months = collect(range(5, 0, -1))->map(function ($monthOffset) {
            return Carbon::now()->subMonths($monthOffset);
        });

        // Get all monthly revenue - use simpler approach
        $monthlyRevenueRaw = Payment::where('payment_status', 'completed')
            ->whereNotNull('payment_date')
            ->get(['payment_date', 'amount']);

        // Group by month manually
        $monthlyGrouped = $monthlyRevenueRaw->groupBy(function ($item) {
            return Carbon::parse($item->payment_date)->format('Y-m');
        })->map(function ($group) {
            return $group->sum('amount');
        });

        // Build final array with all months
        $monthlyData = $months->map(function ($month) use ($monthlyGrouped) {
            return $monthlyGrouped->get($month->format('Y-m'), 0);
        })->all();

        $charts = [
            'monthly_labels' => $months->map(fn ($month) => $month->format('M'))->all(),
            'monthly_revenue' => $monthlyData,
            'shipment_status_labels' => array_keys($shipmentStatus),
            'shipment_status_data' => array_values($shipmentStatus),
            'vehicle_status_labels' => array_keys($vehicleStatus),
            'vehicle_status_data' => array_values($vehicleStatus),
            'payment_status_labels' => array_keys($paymentStatus),
            'payment_status_data' => array_values($paymentStatus),
        ];

        $statCards = match ($userRole) {
            'admin', 'manager' => [
                ['title' => 'Total Orders', 'description' => 'Jumlah semua order', 'value' => $stats['total_orders'], 'icon' => 'shopping-cart', 'format' => 'number'],
                ['title' => 'Total Shipments', 'description' => 'Jumlah pengiriman', 'value' => $stats['total_shipments'], 'icon' => 'truck', 'format' => 'number'],
                ['title' => 'Total Revenue', 'description' => 'Pembayaran selesai', 'value' => $stats['total_revenue'], 'icon' => 'dollar-sign', 'format' => 'currency'],
                ['title' => 'Active Shipments', 'description' => 'Dalam proses', 'value' => $stats['active_shipments'], 'icon' => 'clock', 'format' => 'number'],
            ],
            'kasir' => [
                ['title' => 'Total Orders', 'description' => 'Jumlah semua order', 'value' => $stats['total_orders'], 'icon' => 'shopping-cart', 'format' => 'number'],
                ['title' => 'Pending Payments', 'description' => 'Menunggu pembayaran', 'value' => $stats['pending_payments'], 'icon' => 'clock', 'format' => 'number'],
                ['title' => 'Completed Revenue', 'description' => 'Pendapatan selesai', 'value' => $stats['total_revenue'], 'icon' => 'dollar-sign', 'format' => 'currency'],
                ['title' => 'Failed Payments', 'description' => 'Pembayaran gagal', 'value' => $stats['failed_payments'], 'icon' => 'alert-circle', 'format' => 'number'],
            ],
            'kurir' => [
                ['title' => 'Total Shipments', 'description' => 'Jumlah semua pengiriman', 'value' => $stats['total_shipments'], 'icon' => 'truck', 'format' => 'number'],
                ['title' => 'Active Shipments', 'description' => 'Pengiriman dalam proses', 'value' => $stats['active_shipments'], 'icon' => 'clock', 'format' => 'number'],
                ['title' => 'Available Vehicles', 'description' => 'Kendaraan siap jalan', 'value' => $stats['available_vehicles'], 'icon' => 'truck', 'format' => 'number'],
                ['title' => 'Delivered Shipments', 'description' => 'Pengiriman selesai', 'value' => $stats['delivered_shipments'], 'icon' => 'check-circle', 'format' => 'number'],
            ],
            default => [
                ['title' => 'Total Orders', 'description' => 'Jumlah semua order', 'value' => $stats['total_orders'], 'icon' => 'shopping-cart', 'format' => 'number'],
                ['title' => 'Total Shipments', 'description' => 'Jumlah pengiriman', 'value' => $stats['total_shipments'], 'icon' => 'truck', 'format' => 'number'],
                ['title' => 'Total Revenue', 'description' => 'Pembayaran selesai', 'value' => $stats['total_revenue'], 'icon' => 'dollar-sign', 'format' => 'currency'],
                ['title' => 'Active Shipments', 'description' => 'Dalam proses', 'value' => $stats['active_shipments'], 'icon' => 'clock', 'format' => 'number'],
            ],
        };

        return view('admin.dashboard', compact('stats', 'userRole', 'charts', 'statCards'));
    }
}