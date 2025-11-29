<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\{Product, Category};

class ProductManagement extends Component
{
    use WithPagination, WithFileUploads;

    public $search = '';
    public $showModal = false;
    public $editMode = false;
    
    public $product_id, $category_id, $name, $description, $price, $stock, $image, $is_best_seller = false, $is_new = false;

    protected $rules = [
        'category_id' => 'required',
        'name' => 'required|min:3',
        'description' => 'nullable',
        'price' => 'required|numeric|min:0',
        'stock' => 'required|integer|min:0',
        'image' => 'nullable|image|max:2048',
    ];

    public function createProduct()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        $this->product_id = $product->product_id;
        $this->category_id = $product->category_id;
        $this->name = $product->name;
        $this->description = $product->description;
        $this->price = $product->price;
        $this->stock = $product->stock;
        $this->is_best_seller = $product->is_best_seller;
        $this->is_new = $product->is_new;
        
        $this->editMode = true;
        $this->showModal = true;
    }

    public function saveProduct()
    {
        $this->validate();

        $data = [
            'category_id' => $this->category_id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'stock' => $this->stock,
            'is_best_seller' => $this->is_best_seller,
            'is_new' => $this->is_new,
        ];

        if ($this->image) {
            $data['image_url'] = $this->image->store('products', 'public');
        }

        if ($this->editMode) {
            Product::find($this->product_id)->update($data);
            session()->flash('message', 'Produk berhasil diupdate!');
        } else {
            Product::create($data);
            session()->flash('message', 'Produk berhasil ditambahkan!');
        }

        $this->closeModal();
    }

    public function deleteProduct($id)
    {
        Product::destroy($id);
        session()->flash('message', 'Produk berhasil dihapus!');
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    private function resetForm()
    {
        $this->product_id = null;
        $this->category_id = '';
        $this->name = '';
        $this->description = '';
        $this->price = '';
        $this->stock = '';
        $this->image = null;
        $this->is_best_seller = false;
        $this->is_new = false;
        $this->editMode = false;
    }

    public function render()
    {
        $products = Product::with('category')
            ->when($this->search, function($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        $categories = Category::all();

        return view('livewire.admin.product-management', [
            'products' => $products,
            'categories' => $categories,
        ])->layout('components.layouts.admin', ['header' => 'Manajemen Produk']);
    }
}