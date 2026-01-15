<?php

namespace App\Livewire\App\Web\Review;

use App\Models\Appointment;
use App\Models\Review;
use Livewire\Component;

class AddReviewComponent extends Component
{
    public $appointment_id;
    public $starRating = 0;
    public $review_content = '';
    public $doctor_id;

    public function mount($appointment_id)
    {
        $this->appointment_id = $appointment_id;
    }

    public function submitReview()
    {
        $this->validate([
            'starRating' => 'required|integer|min:1|max:5',
            'review_content' => 'required|string|max:1000',
        ]);

        $appointment = Appointment::find($this->appointment_id);
        if (!$appointment) {
            $this->dispatch('error', ['message' => 'Appointment not found.']);
            return;
        }

        // Check if review already exists
        $existingReview = Review::where('appointment_id', $this->appointment_id)
            ->where('user_id', $appointment->user_id)
            ->first();

        if ($existingReview) {
            $this->dispatch('error', ['message' => 'You have already submitted a review for this appointment.']);
            return;
        }

        $review = new Review();
        $review->appointment_id = $this->appointment_id;
        $review->doctor_id = $appointment->doctor_id;
        $review->user_id = $appointment->user_id;
        $review->rating = $this->starRating;
        $review->comment = $this->review_content;
        $review->status = 1; // Active review
        $review->save();

        $this->dispatch('success', ['message' => 'Review submitted successfully.']);
        $this->reset('starRating', 'review_content');
    }

    public function render()
    {
        $appointment = Appointment::find($this->appointment_id);
        
        if (!$appointment) {
            abort(404, 'Appointment not found');
        }

        $this->doctor_id = $appointment->doctor_id;

        $review = Review::where('appointment_id', $this->appointment_id)
            ->where('user_id', $appointment->user_id)
            ->first();

        return view('livewire.app.web.review.add-review-component', [
            'appointment' => $appointment,
            'review' => $review,
        ])->layout('livewire.app.web.layouts.base');
    }
}
