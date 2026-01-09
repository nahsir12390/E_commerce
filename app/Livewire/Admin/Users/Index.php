<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\User;

class Index extends Component
{
    use WithPagination;

    public $search = '';
    public $sortField = 'created_at';
    public $sortDirection = 'desc';
    public $selectedUsers = [];
    public $selectAll = false;
    public $showDeleteModal = false;

    protected $listeners = ['userUpdated' => '$refresh'];

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function sortBy($field)
    {
        if ($this->sortField === $field) {
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortField = $field;
            $this->sortDirection = 'asc';
        }
    }

    public function toggleSelectAll()
    {
        if ($this->selectAll) {
            $this->selectedUsers = $this->getQuery()->pluck('id')->toArray();
        } else {
            $this->selectedUsers = [];
        }
    }

    public function confirmDelete()
    {
        $this->showDeleteModal = true;
    }

    public function deleteSelected()
    {
        // Don't allow deletion of admin users
        $adminUsers = User::whereIn('id', $this->selectedUsers)
            ->where('is_admin', true)
            ->count();

        if ($adminUsers > 0) {
            $this->dispatch('notify', [
                'type' => 'error',
                'message' => 'Cannot delete admin users.'
            ]);
            $this->showDeleteModal = false;
            return;
        }

        User::whereIn('id', $this->selectedUsers)->delete();
        
        $this->selectedUsers = [];
        $this->selectAll = false;
        $this->showDeleteModal = false;
        
        $this->dispatch('notify', [
            'type' => 'success',
            'message' => 'Selected users deleted successfully!'
        ]);
    }

    public function toggleAdminStatus($userId)
    {
        $user = User::find($userId);
        if ($user) {
            $user->update(['is_admin' => !$user->is_admin]);
            $this->dispatch('userUpdated');
            
            $status = $user->is_admin ? 'admin' : 'regular user';
            $this->dispatch('notify', [
                'type' => 'success',
                'message' => "User updated to {$status}!"
            ]);
        }
    }

    public function getQuery()
    {
        return User::query()
            ->withCount('orders')
            ->where('is_admin', false) // Only show non-admin users
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->orderBy($this->sortField, $this->sortDirection);
    }

    public function render()
    {
        return view('livewire.admin.users.index', [
            'users' => $this->getQuery()->paginate(15),
        ]);
    }
}