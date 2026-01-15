<?php

namespace App\Livewire\Admin\Auth;

use Livewire\Component;

class PasswordResetSuccessComponent extends Component
{
    public function render()
    {
        return view('livewire.admin.auth.password-reset-success-component')->layout('livewire.admin.auth.layouts.base');
    }
}
