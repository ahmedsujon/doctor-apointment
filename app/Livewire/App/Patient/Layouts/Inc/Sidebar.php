<?php

namespace App\Livewire\App\Patient\Layouts\Inc;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class Sidebar extends Component
{
    public $id, $full_name, $specialization, $email, $role;

    public function mount()
    {
        $userId = Auth::id();
        $data = User::where('id', $userId)->first();
        if ($data) {
            $this->id = $data->id;
            $this->full_name = $data->full_name;
            $this->email = $data->email;
            $this->specialization = $data->specialization;
            $this->role = $data->role;
        }
    }

    public function render()
    {
        return view('livewire.app.patient.layouts.inc.sidebar');
    }
}
