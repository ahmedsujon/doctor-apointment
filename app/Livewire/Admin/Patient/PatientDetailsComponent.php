<?php

namespace App\Livewire\Admin\Patient;

use App\Models\User;
use Livewire\Component;

class PatientDetailsComponent extends Component
{
    public $patient;

    public function mount($id)
    {
        $this->patient = User::where('role', 'patient')->findOrFail($id);
    }

    public function render()
    {
        return view('livewire.admin.patient.patient-details-component', [
            'patient' => $this->patient,
        ])->layout('livewire.admin.layouts.base');
    }
}
