<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Order;

class UserDashboard extends Component
{
    public function render()
    {
        $stats = [
            'totalOrders' => Order::where('user_id', auth()->id())->count(),
            'pendingOrders' => Order::where('user_id', auth()->id())->where('status', 'pending')->count(),
            'completedOrders' => Order::where('user_id', auth()->id())->where('status', 'completed')->count(),
        ];

        $recentOrders = Order::where('user_id', auth()->id())->latest()->take(5)->get();

        return view('livewire.user-dashboard', [
            'stats' => $stats,
            'recentOrders' => $recentOrders,
        ])->layout('components.layouts.app');
    }
}