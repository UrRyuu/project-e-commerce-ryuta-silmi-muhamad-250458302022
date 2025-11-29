<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Category;

class HomePage extends Component
{
    public function render()
    {
        $newProducts = Product::where('is_new', true)->latest()->take(4)->get();
        $bestSellers = Product::where('is_best_seller', true)->take(4)->get();
        $categories = Category::all();

        return view('livewire.home-page', [
            'newProducts' => $newProducts,
            'bestSellers' => $bestSellers,
            'categories' => $categories,
        ])->layout('components.layouts.app');
    }
}