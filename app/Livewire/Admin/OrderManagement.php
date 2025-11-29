<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;

class OrderManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $statusFilter = '';

    public function updateStatus($orderId, $status)
    {
        $order = Order::find($orderId);
        if ($order) {
            $order->status = $status;
            $order->save();
            session()->flash('message', 'Status pesanan berhasil diupdate!');
        }
    }

    public function render()
    {
        $orders = Order::with(['user', 'orderItems.product'])
            ->when($this->search, function($query) {
                $query->whereHas('user', function($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->statusFilter, function($query) {
                $query->where('status', $this->statusFilter);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.order-management', [
            'orders' => $orders,
        ])->layout('components.layouts.admin', ['header' => 'Manajemen Pesanan']);
    }
}