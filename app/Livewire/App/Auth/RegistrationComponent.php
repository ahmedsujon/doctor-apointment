<?php

namespace App\Livewire\App\Auth;

use Livewire\Component;

class RegistrationComponent extends Component
{
    public function render()
    {
        return view('livewire.app.auth.registration-component')->layout('livewire.app.auth.layouts.base');
    }
}
