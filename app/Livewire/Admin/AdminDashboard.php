<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\{Product, Order, User};
use Illuminate\Support\Facades\DB;


class AdminDashboard extends Component
{
    public function render()
    {
        $stats = [
            'totalProducts' => Product::count(),
            'totalOrders' => Order::count(),
            'totalUsers' => User::where('role', 'user')->count(),
            'totalRevenue' => Order::where('status', 'completed')->sum('total_amount'),
            'pendingOrders' => Order::where('status', 'pending')->count(),
        ];

        $recentOrders = Order::with('user')->latest()->take(5)->get();
        $lowStock = Product::where('stock', '<', 10)->take(5)->get();

        return view('livewire.admin.admin-dashboard', [
            'stats' => $stats,
            'recentOrders' => $recentOrders,
            'lowStock' => $lowStock,
        ])->layout('components.layouts.admin', ['header' => 'Dashboard']);
    }
}