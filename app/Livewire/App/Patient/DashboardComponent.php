<?php

namespace App\Livewire\App\Patient;

use App\Models\User;
use Livewire\Component;
use App\Models\Department;
use App\Models\Appointment;
use App\Models\Review;
use Livewire\WithPagination;
use Illuminate\Support\Facades\Auth;

class DashboardComponent extends Component
{
    use WithPagination;
    public $searchTerm, $sortingValue = 10, $delete_id, $edit_id, $roles, $all_ids = [];

    public $id, $full_name, $email, $phone, $password, $role = 'patient', $avatar, $cover, $uploadedAvatar, $uploadeCover, $specialization, $blood_group, $date_of_birth, $address, $gender, $blood_pressure, $height, $weight, $heart_rate, $spo2, $blood_glucose, $bmi, $temperature, $bmp;

    public function mount()
    {
        $userId = Auth::id();
        $data = User::where('id', $userId)->first();
        if ($data) {
            $this->id = $data->id;
            $this->full_name = $data->full_name;
            $this->specialization = $data->specialization;
            $this->email = $data->email;
            $this->phone = $data->phone;
            $this->avatar = $data->avatar;
            $this->cover = $data->cover;
            $this->date_of_birth = $data->date_of_birth;
            $this->address = $data->address;
            $this->gender = $data->gender;
            $this->blood_group = $data->blood_group;
            $this->blood_pressure = $data->blood_pressure;
            $this->height = $data->height;
            $this->weight = $data->weight;
            $this->spo2 = $data->spo2;
            $this->heart_rate = $data->heart_rate;
            $this->blood_glucose = $data->blood_glucose;
            $this->bmi = $data->bmi;
            $this->temperature = $data->temperature;
            $this->bmp = $data->bmp;
        }
    }

    public function render()
    {
        $userId = Auth::id();

        // Get approved appointments ordered by date
        $approved_appointments = Appointment::where('user_id', $userId)
            ->where('status', 'approved')
            ->orderBy('date', 'asc')
            ->orderBy('time', 'asc')
            ->take(2)
            ->get();

        // Get completed appointments ordered by date
        $solved_appointments = Appointment::where('user_id', $userId)
            ->where('status', 'completed')
            ->orderBy('date', 'desc')
            ->orderBy('time', 'desc')
            ->take(2)
            ->get();

        // Get all departments (no pagination for dashboard)
        $departments = Department::orderBy('name', 'asc')->get();

        // Calculate counts properly
        $approved_count = Appointment::where('user_id', $userId)
            ->where('status', 'approved')
            ->count();
        
        $solved_count = Appointment::where('user_id', $userId)
            ->where('status', 'completed')
            ->count();

        // Add review data to appointments
        $approved_appointments->transform(function ($appointment) {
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
            return $appointment;
        });

        $solved_appointments->transform(function ($appointment) {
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
            return $appointment;
        });

        $this->dispatch('reload_scripts');

        return view('livewire.app.patient.dashboard-component', [
            'approved_appointments' => $approved_appointments,
            'solved_appointments' => $solved_appointments,
            'approved_count' => $approved_count,
            'solved_count' => $solved_count,
            'departments' => $departments,
        ])->layout('livewire.app.patient.layouts.base');
    }
}
