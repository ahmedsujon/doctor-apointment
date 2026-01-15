<?php

namespace App\Livewire\App\Web;

use Livewire\Component;

class IndexComponent extends Component
{
    public function mount()
    {
        if (user() && user()->role == 'patient') {
            return redirect()->route('patient.dashboard');
        } elseif (user() && user()->role == 'doctor') {
            return redirect()->route('doctor.dashboard');
        } else {
            return redirect()->route('login');
        }
    }

    public function render()
    {
        return view('livewire.app.web.index-component')->layout('livewire.app.web.layouts.base');
    }
}
