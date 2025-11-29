<?php
namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterPage extends Component
{
    public $name = '';
    public $email = '';
    public $phone = '';
    public $address = '';
    public $password = '';
    public $password_confirmation = '';

    protected $rules = [
        'name' => 'required|min:3',
        'email' => 'required|email|unique:users,email',
        'phone' => 'required|min:10',
        'address' => 'required',
        'password' => 'required|min:6|confirmed',
    ];

    public function register()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'address' => $this->address,
            'password' => Hash::make($this->password),
            'role' => 'user',
        ]);

        Auth::login($user);

        session()->flash('message', 'Registrasi berhasil! Selamat datang.');

        return redirect('/');
    }

    public function render()
    {
        return view('livewire.register-page')->layout('components.layouts.app');
    }
}