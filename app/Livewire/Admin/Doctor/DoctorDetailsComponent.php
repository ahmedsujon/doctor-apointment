<?php

namespace App\Livewire\Admin\Doctor;

use App\Models\User;
use App\Models\Review;
use Livewire\Component;
use App\Models\Appointment;

class DoctorDetailsComponent extends Component
{
    public User $doctor;

    public function mount($id)
    {
        $clinicId = authAdminId();
        
        // Verify the doctor belongs to the admin's clinic
        $this->doctor = User::where('role', 'doctor')
            ->where('clinic_id', $clinicId)
            ->findOrFail($id);
    }

    // Approve Review
    public function approveReview($reviewId)
    {
        $review = Review::where('doctor_id', $this->doctor->id)->find($reviewId);
        
        if ($review) {
            $review->status = 1;
            $review->save();
            $this->dispatch('success', ['message' => 'Review approved successfully.']);
        } else {
            $this->dispatch('error', ['message' => 'Review not found.']);
        }
    }

    public function render()
    {
        $doctorId = $this->doctor->id;
        
        // Get reviews (limit to 10 for display, ordered by newest)
        $patientReviews = Review::where('doctor_id', $doctorId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        // Count total unique patients (patients who have appointments with this doctor)
        $patientIds = Appointment::where('doctor_id', $doctorId)
            ->distinct()
            ->pluck('user_id')
            ->toArray();
        $totalPatients = !empty($patientIds) ? count($patientIds) : 0;

        // Count total approved reviews
        $totalReviews = Review::where('doctor_id', $doctorId)
            ->where('status', 1)
            ->count();
        
        $averageRating = $totalReviews > 0 
            ? (int) round(Review::where('doctor_id', $doctorId)
                ->where('status', 1)
                ->avg('rating')) 
            : 0;

        // Calculate rating counts (only approved reviews)
        $rating5Count = Review::where('doctor_id', $doctorId)
            ->where('status', 1)
            ->where('rating', 5)
            ->count();
        $rating4Count = Review::where('doctor_id', $doctorId)
            ->where('status', 1)
            ->where('rating', 4)
            ->count();
        $rating3Count = Review::where('doctor_id', $doctorId)
            ->where('status', 1)
            ->where('rating', 3)
            ->count();
        $rating2Count = Review::where('doctor_id', $doctorId)
            ->where('status', 1)
            ->where('rating', 2)
            ->count();
        $rating1Count = Review::where('doctor_id', $doctorId)
            ->where('status', 1)
            ->where('rating', 1)
            ->count();

        // Calculate percentages for progress bars
        $percent5 = $totalReviews > 0 ? round(($rating5Count / $totalReviews) * 100) : 0;
        $percent4 = $totalReviews > 0 ? round(($rating4Count / $totalReviews) * 100) : 0;
        $percent3 = $totalReviews > 0 ? round(($rating3Count / $totalReviews) * 100) : 0;
        $percent2 = $totalReviews > 0 ? round(($rating2Count / $totalReviews) * 100) : 0;
        $percent1 = $totalReviews > 0 ? round(($rating1Count / $totalReviews) * 100) : 0;

        return view('livewire.admin.doctor.doctor-details-component', [
            'doctor' => $this->doctor,
            'totalPatients' => $totalPatients,
            'patientReviews' => $patientReviews,
            'totalReviews' => $totalReviews,
            'averageRating' => $averageRating,
            'percent5' => $percent5,
            'percent4' => $percent4,
            'percent3' => $percent3,
            'percent2' => $percent2,
            'percent1' => $percent1,
            'rating5Count' => $rating5Count,
            'rating4Count' => $rating4Count,
            'rating3Count' => $rating3Count,
            'rating2Count' => $rating2Count,
            'rating1Count' => $rating1Count,
        ])->layout('livewire.admin.layouts.base');
    }
}
