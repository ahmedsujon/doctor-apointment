<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use Livewire\Component;

class UserActivityComponent extends Component
{
    public $user;

    public function mount($id)
    {
        $this->user = User::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.admin.users.user-activity-component', [
            'user' => $this->user,
        ])->layout('livewire.admin.layouts.base');
    }
}
