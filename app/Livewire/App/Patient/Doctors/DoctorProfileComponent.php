<?php

namespace App\Livewire\App\Patient\Doctors;

use App\Models\User;
use App\Models\Review;
use Livewire\Component;
use App\Models\Appointment;

class DoctorProfileComponent extends Component
{
    public User $doctor;

    public function mount($id)
    {
        $this->doctor = User::where('role', 'doctor')->findOrFail($id);
    }

    public function render()
    {
        $patientReviews = Review::where('doctor_id', $this->doctor->id)
            ->where('status', 1)
            ->get();

        $totalPatients = Appointment::where('doctor_id', $this->doctor->id)->count();

        // Count total reviews
        $totalReviews = $patientReviews->count();
        $averageRating = $totalReviews > 0 ? round($patientReviews->avg('rating'), 1) : 0;

        $percent5 = $patientReviews->where('rating', 5)->count();
        $percent4 = $patientReviews->where('rating', 4)->count();
        $percent3 = $patientReviews->where('rating', 3)->count();
        $percent2 = $patientReviews->where('rating', 2)->count();
        $percent1 = $patientReviews->where('rating', 1)->count();

        return view('livewire.app.patient.doctors.doctor-profile-component', [
            'doctor' => $this->doctor,
            'patientReviews' => $patientReviews,
            'totalReviews' => $totalReviews,
            'averageRating' => $averageRating,
            'totalPatients' => $totalPatients,
            'percent5' => $percent5,
            'percent4' => $percent4,
            'percent3' => $percent3,
            'percent2' => $percent2,
            'percent1' => $percent1,
        ])->layout('livewire.app.patient.layouts.base');
    }
}
