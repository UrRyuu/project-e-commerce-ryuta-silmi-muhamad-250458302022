<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Cart;

class CartPage extends Component
{
    public function updateQuantity($cartId, $quantity)
    {
        $cart = Cart::find($cartId);
        
        if ($cart && $cart->user_id == auth()->id()) {
            if ($quantity > 0 && $quantity <= $cart->product->stock) {
                $cart->quantity = $quantity;
                $cart->save();
                
                $this->dispatch('cartUpdated');
            }
        }
    }

    public function removeItem($cartId)
    {
        $cart = Cart::find($cartId);
        
        if ($cart && $cart->user_id == auth()->id()) {
            $cart->delete();
            session()->flash('message', 'Item berhasil dihapus dari keranjang.');
            $this->dispatch('cartUpdated');
        }
    }

    public function clearCart()
    {
        Cart::where('user_id', auth()->id())->delete();
        session()->flash('message', 'Keranjang berhasil dikosongkan.');
        $this->dispatch('cartUpdated');
    }

    public function render()
    {
        $cartItems = Cart::with('product.category')
                        ->where('user_id', auth()->id())
                        ->get();

        $total = $cartItems->sum(function($item) {
            return $item->product->price * $item->quantity;
        });

        return view('livewire.cart-page', [
            'cartItems' => $cartItems,
            'total' => $total,
        ])->layout('components.layouts.app');
    }
}