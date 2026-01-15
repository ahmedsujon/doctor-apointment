<?php

namespace App\Livewire\App\Doctor\Profile;

use App\Models\User;
use App\Models\Review;
use Livewire\Component;
use App\Models\Appointment;
use Illuminate\Support\Facades\Auth;

class ProfileComponent extends Component
{
    public $id, $full_name, $email, $phone, $role = 'doctor', $avatar, $cover, $uploadedAvatar, $uploadedCover, $designation_id, $blood_group, $date_of_birth, $year_of_experience, $specialization, $address, $gender, $bio, $services_offered, $expertise, $education, $insurance_accepted, $created_at, $status;

    public function mount()
    {
        $userId = Auth::id();
        $data = User::where('id', $userId)->first();
        if ($data) {
            $this->id = $data->id;
            $this->full_name = $data->full_name;
            $this->email = $data->email;
            $this->phone = $data->phone;
            $this->uploadedAvatar = $data->avatar;
            $this->uploadedCover = $data->cover;

            $this->blood_group = $data->blood_group;
            $this->date_of_birth = $data->date_of_birth;
            $this->address = $data->address;
            $this->gender = $data->gender;

            $this->designation_id = $data->designation_id;
            $this->year_of_experience = $data->year_of_experience;
            $this->specialization = $data->specialization;
            $this->services_offered = $data->services_offered;
            $this->expertise = $data->expertise;
            $this->education = $data->education;
            $this->insurance_accepted = $data->insurance_accepted;
            $this->created_at = $data->created_at;
            $this->bio = $data->bio;
            $this->status = $data->status;
        }
        // dd($this->status);
    }

    //Update Status
    public function changeStatus($id)
    {
        $data = User::find($id);
        $data->status = $data->status == 1 ? 0 : 1;
        $data->save();
        $this->dispatch('success', ['message' => 'Status changed successfully.']);
    }

    //Approve Review
    public function approveReview($reviewId)
    {
        $review = Review::where('doctor_id', user()->id)->find($reviewId);
        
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
        $doctorId = user()->id;
        
        $patientReviews = Review::where('doctor_id', $doctorId)
            ->orderBy('created_at', 'desc')
            ->limit(10)
            ->get();

        $totalPatients = Appointment::where('doctor_id', $doctorId)->count();

        // Count total reviews
        $totalReviews = Review::where('doctor_id', $doctorId)->where('status', 1)->count();
        $averageRating = $totalReviews > 0 ? (int) round(Review::where('doctor_id', $doctorId)->where('status', 1)->avg('rating')) : 0;

        // Calculate rating counts
        $rating5Count = Review::where('doctor_id', $doctorId)->where('status', 1)->where('rating', 5)->count();
        $rating4Count = Review::where('doctor_id', $doctorId)->where('status', 1)->where('rating', 4)->count();
        $rating3Count = Review::where('doctor_id', $doctorId)->where('status', 1)->where('rating', 3)->count();
        $rating2Count = Review::where('doctor_id', $doctorId)->where('status', 1)->where('rating', 2)->count();
        $rating1Count = Review::where('doctor_id', $doctorId)->where('status', 1)->where('rating', 1)->count();

        // Calculate percentages for progress bars
        $percent5 = $totalReviews > 0 ? round(($rating5Count / $totalReviews) * 100) : 0;
        $percent4 = $totalReviews > 0 ? round(($rating4Count / $totalReviews) * 100) : 0;
        $percent3 = $totalReviews > 0 ? round(($rating3Count / $totalReviews) * 100) : 0;
        $percent2 = $totalReviews > 0 ? round(($rating2Count / $totalReviews) * 100) : 0;
        $percent1 = $totalReviews > 0 ? round(($rating1Count / $totalReviews) * 100) : 0;

        return view('livewire.app.doctor.profile.profile-component', [
            'patientReviews' => $patientReviews,
            'totalReviews' => $totalReviews,
            'averageRating' => $averageRating,
            'totalPatients' => $totalPatients,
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
        ])->layout('livewire.app.doctor.layouts.base');
    }
}
