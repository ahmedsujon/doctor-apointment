<?php

namespace App\Livewire\App\Patient\Profile;

use App\Models\Appointment;
use App\Models\User;
use App\Models\Review;
use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class ProfileComponent extends Component
{
    public $id, $full_name, $email, $phone, $password, $role = 'patient', $avatar, $cover, $uploadedAvatar, $uploadeCover, $specialization, $blood_group, $bmi, $temperature, $date_of_birth, $address, $gender, $blood_pressure, $height, $weight, $spo2, $blood_glucose;

    public function mount()
    {
        $userId = Auth::id();
        $data = User::where('id', $userId)->first();
        if ($data) {
            $this->id = $data->id;
            $this->full_name = $data->full_name;
            $this->email = $data->email;
            $this->phone = $data->phone;
            $this->avatar = $data->avatar;
            $this->uploadedAvatar = $data->avatar;
            $this->uploadeCover = $data->cover;

            $this->blood_group = $data->blood_group;
            $this->date_of_birth = $data->date_of_birth;
            $this->address = $data->address;
            $this->gender = $data->gender;

            $this->blood_pressure = $data->blood_pressure;
            $this->height = $data->height;
            $this->weight = $data->weight;
            $this->spo2 = $data->spo2;
            $this->blood_glucose = $data->blood_glucose;
            $this->bmi = $data->bmi;
            $this->temperature = $data->temperature;
        }
    }

    public function render()
    {
        $userId = Auth::id();
        
        // Get appointments ordered by date (upcoming first)
        $appointments = Appointment::where('user_id', $userId)
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->get();

        // Add review data and calculate days left for each appointment
        $appointments->transform(function ($appointment) {
            $doctor = User::find($appointment->doctor_id);
            if ($doctor) {
                $reviews = Review::where('doctor_id', $doctor->id)
                    ->where('status', 1)
                    ->get();
                
                $totalReviews = $reviews->count();
                $averageRating = $totalReviews > 0 ? round($reviews->avg('rating'), 1) : 0;
                
                $appointment->doctor = $doctor;
                $appointment->review_total = $totalReviews;
                $appointment->review_average = $averageRating;
            }

            // Calculate days left for upcoming appointments
            if ($appointment->status === 'approved' || $appointment->status === 'pending') {
                $appointmentDate = Carbon::parse($appointment->date);
                $now = Carbon::now();
                
                if ($appointmentDate->isFuture()) {
                    $daysLeft = $now->diffInDays($appointmentDate);
                    $appointment->days_left = $daysLeft;
                } else {
                    $appointment->days_left = null;
                }
            } else {
                $appointment->days_left = null;
            }

            return $appointment;
        });

        return view('livewire.app.patient.profile.profile-component', [
            'appointments' => $appointments
        ])->layout('livewire.app.patient.layouts.base');
    }
}
