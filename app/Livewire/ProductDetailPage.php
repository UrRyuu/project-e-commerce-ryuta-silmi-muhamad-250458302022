<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Cart;

class ProductDetailPage extends Component
{
    public $product;
    public $quantity = 1;

    public function mount($id)
    {
        $this->product = Product::with('category')->findOrFail($id);
    }

    public function incrementQuantity()
    {
        if ($this->quantity < $this->product->stock) {
            $this->quantity++;
        }
    }

    public function decrementQuantity()
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function addToCart()
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $cart = Cart::where('user_id', auth()->id())
                    ->where('product_id', $this->product->product_id)
                    ->first();

        if ($cart) {
            $cart->quantity += $this->quantity;
            $cart->save();
        } else {
            Cart::create([
                'user_id' => auth()->id(),
                'product_id' => $this->product->product_id,
                'quantity' => $this->quantity,
            ]);
        }

        session()->flash('message', 'Produk berhasil ditambahkan ke keranjang!');
        $this->dispatch('cartUpdated');
    }

    public function buyNow()
    {
        $this->addToCart();
        return redirect()->route('cart');
    }

    public function render()
    {
        $relatedProducts = Product::where('category_id', $this->product->category_id)
                                  ->where('product_id', '!=', $this->product->product_id)
                                  ->take(4)
                                  ->get();

        return view('livewire.product-detail-page', [
            'relatedProducts' => $relatedProducts
        ])->layout('components.layouts.app');
    }
}