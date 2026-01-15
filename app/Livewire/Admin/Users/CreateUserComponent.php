<?php

namespace App\Livewire\Admin\Users;

use Livewire\Component;

class CreateUserComponent extends Component
{
    public function render()
    {
        return view('livewire.admin.users.create-user-component')->layout('livewire.admin.layouts.base');
    }
}
