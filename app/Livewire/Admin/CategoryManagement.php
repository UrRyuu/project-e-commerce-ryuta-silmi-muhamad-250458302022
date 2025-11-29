<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Category;
use Illuminate\Support\Str;

class CategoryManagement extends Component
{
    use WithPagination;

    public $search = '';
    public $showModal = false;
    public $editMode = false;

    public $category_id; // ini akan menyimpan id real dari database
    public $name;
    public $slug;
    public $description;

    protected function rules()
    {
        return [
            'name'        => 'required|min:3',
            'slug'        => 'required|unique:categories,slug,' . $this->category_id,
            'description' => 'nullable',
        ];
    }

    /** -----------------------------
     *  OPEN / CLOSE MODAL
     * -----------------------------*/
    public function createCategory()
    {
        $this->resetForm();
        $this->showModal = true;
    }

    public function editCategory($id)
    {
        $category = Category::findOrFail($id);

        // Pakai kolom id yang benar, bukan category_id
        $this->category_id  = $category->id;
        $this->name         = $category->name;
        $this->slug         = $category->slug;
        $this->description  = $category->description;

        $this->editMode = true;
        $this->showModal = true;
    }

    public function closeModal()
    {
        $this->showModal = false;
        $this->resetForm();
    }

    /** -----------------------------
     *  CRUD LOGIC
     * -----------------------------*/
    public function saveCategory()
    {
        // Auto slug mengikuti name
        $this->slug = Str::slug($this->name);

        $this->validate();

        $data = [
            'name'        => $this->name,
            'slug'        => $this->slug,
            'description' => $this->description,
        ];

        if ($this->editMode) {

            // update berdasarkan id asli
            Category::where('id', $this->category_id)->update($data);
            session()->flash('message', 'Kategori berhasil diperbarui!');

        } else {

            Category::create($data);
            session()->flash('message', 'Kategori berhasil ditambahkan!');

        }

        $this->closeModal();
    }

    public function deleteCategory($id)
    {
        Category::destroy($id);
        session()->flash('message', 'Kategori berhasil dihapus!');
    }

    /** -----------------------------
     *  HELPERS
     * -----------------------------*/
    private function resetForm()
    {
        $this->category_id  = null;
        $this->name         = '';
        $this->slug         = '';
        $this->description  = '';
        $this->editMode     = false;
    }

    public function updatingSearch()
    {
        $this->resetPage();
    }

    /** -----------------------------
     *  RENDER PAGE
     * -----------------------------*/
    public function render()
    {
        $categories = Category::when($this->search, function ($query) {
                $query->where('name', 'like', '%' . $this->search . '%');
            })
            ->latest()
            ->paginate(10);

        return view('livewire.admin.category-management', [
            'categories' => $categories,
        ])->layout('components.layouts.admin', [
            'header' => 'Manajemen Kategori'
        ]);
    }
}
