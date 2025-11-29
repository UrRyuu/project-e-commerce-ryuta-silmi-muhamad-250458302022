<?php
namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;

class UserManagement extends Component
{
    use WithPagination;

    public $search = '';

    public function deleteUser($id)
    {
        $user = User::find($id);
        if ($user && !$user->isAdmin()) {
            $user->delete();
            session()->flash('message', 'User berhasil dihapus!');
        }
    }

    public function render()
    {
        $users = User::when($this->search, function($query) {
                $query->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
            })
            ->paginate(10);

        return view('livewire.admin.user-management', [
            'users' => $users,
        ])->layout('components.layouts.admin', ['header' => 'Manajemen Pengguna']);
    }
}