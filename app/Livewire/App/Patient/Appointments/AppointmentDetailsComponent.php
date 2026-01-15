<?php

namespace App\Livewire\App\Patient\Appointments;

use App\Models\Appointment;
use App\Models\Review;
use Livewire\Component;

class AppointmentDetailsComponent extends Component
{
    public $appointment_id;
    public function mount($id)
    {
        $this->appointment_id = $id;
    }

    public $starRating = 0, $review_content = '', $doctor_id;

    public function submitReview()
    {
        $this->validate([
            'starRating'     => 'required|integer|min:1|max:5',
            'review_content' => 'required|string|max:1000',
        ]);

        $review = new Review();
        $review->appointment_id = $this->appointment_id;
        $review->doctor_id = $this->doctor_id;
        $review->user_id = authUserId();
        $review->rating = $this->starRating;
        $review->comment = $this->review_content;
        $review->save();

        $this->dispatch('success', ['message' => 'Review submitted successfully.']);
        $this->reset('starRating', 'review_content');
    }

    public function render()
    {
        $appointment = Appointment::where('user_id', authUserId())->find($this->appointment_id);
        $this->doctor_id = $appointment->doctor_id;

        $review = Review::where('appointment_id', $this->appointment_id)->where('user_id', authUserId())->first();

        return view('livewire.app.patient.appointments.appointment-details-component', [
            'appointment' => $appointment,
            'review' => $review,
        ])->layout('livewire.app.patient.layouts.base');
    }
}
