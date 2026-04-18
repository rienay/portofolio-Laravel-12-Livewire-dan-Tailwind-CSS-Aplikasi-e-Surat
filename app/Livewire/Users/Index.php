<?php

namespace App\Livewire\Users;

use Livewire\Component;
use App\Models\User;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Title;
use Flux\Flux;

class Index extends Component
{
    use WithPagination;

    public $selectedUserId;

    #[Title('Manajemen User')]
    public function render()
    {
        $users = User::whereDoesntHave('roles', function ($q) {
            $q->where('name', 'admin');
        })->orderBy('name')->paginate(10);

        return view('livewire.users.index', [
            'users' => $users,
        ]);
    }
    
    public function confirmDelete($id)
    {
        $this->selectedUserId = $id;
        Flux::modal('delete-user')->show();
    }

    public function deleteUser()
    {
        User::findOrFail($this->selectedUserId)->delete();
        Flux::modal('delete-user')->close();
        session()->flash('success', 'Pengguna berhasil dihapus.');
    }

    public function confirmReset($id)
    {
        $this->selectedUserId = $id;
        Flux::modal('reset-password')->show();
    }

    public function resetPassword()
    {
        $user = User::findOrFail($this->selectedUserId);
        $user->password = Hash::make('password123');
        $user->save();

        Flux::modal('reset-password')->close();
        session()->flash('success', 'Password berhasil direset ke "password123".');
    }
}
