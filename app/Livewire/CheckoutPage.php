<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\{Cart, Order, OrderItem};
use Illuminate\Support\Facades\DB;
use Midtrans\Snap;
use Midtrans\Config;

class CheckoutPage extends Component
{
    public $shipping_address;

    protected $rules = [
        'shipping_address' => 'required|min:10',
    ];

    public function mount()
    {
        $this->shipping_address = auth()->user()->address;

        // Midtrans Config
        Config::$serverKey    = config('services.midtrans.server_key');
        Config::$isProduction = false; // Sandbox
        Config::$isSanitized  = true;
        Config::$is3ds        = true;
    }

    public function checkout()
    {
        $this->validate();

        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        if ($cartItems->isEmpty()) {
            session()->flash('error', 'Keranjang kosong!');
            return;
        }

        // Hitung total
        $total = $cartItems->sum(fn($item) => $item->product->price * $item->quantity);

        // Buat order
        $order = DB::transaction(function () use ($cartItems, $total) {
            $order = Order::create([
                'user_id'          => auth()->id(),
                'total_amount'     => $total,
                'status'           => 'pending',
                'shipping_address' => $this->shipping_address,
            ]);

            foreach ($cartItems as $item) {
                OrderItem::create([
                    'order_id'  => $order->order_id,
                    'product_id'=> $item->product_id,
                    'quantity'  => $item->quantity,
                    'price'     => $item->product->price,
                    'subtotal'  => $item->product->price * $item->quantity,
                ]);

                $item->product->decrement('stock', $item->quantity);
            }

            return $order;
        });

        // Payload Midtrans
        $midtransParams = [
            'transaction_details' => [
                'order_id'     => $order->order_id,
                'gross_amount' => $total,
            ],
            'customer_details' => [
                'first_name' => auth()->user()->name,
                'email'      => auth()->user()->email,
                'phone'      => auth()->user()->phone,
                'shipping_address' => [
                    'address' => $this->shipping_address,
                ]
            ]
        ];

        // generate snap token
        $snapToken = Snap::getSnapToken($midtransParams);

        // Kirim token ke blade
        $this->dispatch('snap-pay', token: $snapToken);
    }

    public function render()
    {
        $cartItems = Cart::with('product')
            ->where('user_id', auth()->id())
            ->get();

        $total = $cartItems->sum(
            fn($item) => $item->product->price * $item->quantity
        );

        return view('livewire.checkout-page', [
            'cartItems' => $cartItems,
            'total'     => $total,
        ])->layout('components.layouts.app');
    }
}
