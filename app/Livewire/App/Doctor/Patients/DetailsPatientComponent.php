<?php

namespace App\Livewire\App\Doctor\Patients;

use App\Models\User;
use Livewire\Component;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class DetailsPatientComponent extends Component
{
    public $patient;

    public function mount($id)
    {
        $this->patient = User::where('role', 'patient')->findOrFail($id);
    }

    public function render()
    {
        // Get appointments where patient is the user and current doctor is the doctor
        $appointments = Appointment::where('user_id', $this->patient->id)
            ->where('doctor_id', Auth::id())
            ->orderBy('date', 'DESC')
            ->orderBy('time', 'DESC')
            ->get();

        return view('livewire.app.doctor.patients.details-patient-component', [
            'patient' => $this->patient,
            'appointments' => $appointments,
        ])->layout('livewire.app.doctor.layouts.base');
    }
}
