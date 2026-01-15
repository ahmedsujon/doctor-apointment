<?php

namespace App\Livewire\Admin\Patient;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CreatePatientComponent extends Component
{
    use WithFileUploads;
    public $full_name, $email, $phone, $password, $role = 'patient', $avatar, $cover, $uploadedAvatar, $uploadedCover, $specialization, $blood_group, $date_of_birth, $address, $gender, $blood_pressure, $height, $weight, $spo2, $blood_glucose, $bmi, $bmp, $temperature;

    public function updated($field)
    {
        $this->validateOnly($field, [
            'full_name'       => 'required|string|min:3|max:255',
            'email'           => 'required|email|unique:users,email',
            'phone'           => 'nullable',
            'password'        => 'nullable|string|min:8|max:100',
            'role'            => 'required|in:patient,doctor',

            'avatar'          => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'cover'           => 'nullable|file|mimes:jpg,jpeg,png,webp|max:8192',

            'blood_group'     => 'nullable',
            'date_of_birth'   => 'nullable|date|before:today',
            'address'         => 'nullable',
            'gender'          => 'nullable',

            'blood_pressure'  => 'nullable',
            'height'          => 'nullable',
            'weight'          => 'nullable',
            'spo2'            => 'nullable',
            'blood_glucose'   => 'nullable',
            'bmi'             => 'nullable',
            'bmp'             => 'nullable',
            'temperature'     => 'nullable',
        ]);
    }

    public function storeData()
    {
        $validated = $this->validate([
            'full_name'       => 'required|string|min:3|max:255',
            'email'           => 'required|email|unique:users,email',
            'phone'           => 'nullable',
            'password'        => 'nullable|string|min:8|max:100',
            'role'            => 'required|in:patient,doctor',

            'avatar'          => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'cover'           => 'nullable|file|mimes:jpg,jpeg,png,webp|max:8192',

            'blood_group'     => 'nullable',
            'date_of_birth'   => 'nullable|date|before:today',
            'address'         => 'nullable',
            'gender'          => 'nullable',

            'blood_pressure'  => 'nullable',
            'height'          => 'nullable',
            'weight'          => 'nullable',
            'spo2'            => 'nullable',
            'blood_glucose'   => 'nullable',
        ]);

        // Generate random password
        $randomPassword = Str::random(8);

        $user = new User();
        $user->full_name      = $this->full_name;
        $user->email          = $this->email;
        $user->phone          = $this->phone ?? null;
        $user->role           = $this->role;
        $user->password       = Hash::make($this->password);
        $user->clinic_id      = authAdminId();

        $user->blood_group    = $this->blood_group ?? null;
        $user->date_of_birth  = $this->date_of_birth ?? null;
        $user->address        = $this->address ?? null;
        $user->gender         = $this->gender ?? null;

        $user->blood_pressure = $this->blood_pressure ?? null;
        $user->height         = $this->height ?? null;
        $user->weight         = $this->weight ?? null;
        $user->spo2           = $this->spo2 ?? null;
        $user->blood_glucose  = $this->blood_glucose ?? null;
        $user->bmi            = $this->bmi ?? null;
        $user->bmp            = $this->bmp ?? null;
        $user->temperature    = $this->temperature ?? null;

        if ($this->avatar) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->avatar->getClientOriginalExtension();
            $path         = $this->avatar->storeAs('user-images', $fName, 'public_path');
            $user->avatar = 'uploads/' . $path;
        }

        if ($this->cover) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->cover->getClientOriginalExtension();
            $path         = $this->cover->storeAs('user-images', $fName, 'public_path');
            $user->cover = 'uploads/' . $path;
        }

        $user->save();

        // Prepare data for email
        $data = [
            'full_name' => $user->full_name,
            'email' => $user->email,
            'password' => $randomPassword,
        ];
        // Send email
        Mail::send('emails.user-registration-email', $data, function ($message) use ($data) {
            $message->to($data['email'])
                ->subject('Your Account Credentials for Doctor Appointment System');
        });

        $this->reset(['full_name', 'email']);

        $this->dispatch('success', ['message' => 'Patient added successfully!']);
    }


    public function getCompletionPercentageProperty()
    {
        $totalFields = 16; // Total number of important fields to track
        $filledFields = 0;

        // If no fields are filled, return 0
        $hasAnyData = !empty($this->full_name) || !empty($this->email) || !empty($this->phone) || 
                      !empty($this->gender) || !empty($this->blood_group) || !empty($this->date_of_birth) ||
                      !empty($this->blood_pressure) || !empty($this->height) || !empty($this->weight);
        
        if (!$hasAnyData) {
            return 0;
        }

        // General Info (3 fields)
        if (!empty($this->full_name)) {
            $filledFields++;
        }
        if (!empty($this->email)) {
            $filledFields++;
        }
        if (!empty($this->avatar) || !empty($this->uploadedAvatar)) {
            $filledFields++;
        }

        // Personal Info (5 fields)
        if (!empty($this->phone)) {
            $filledFields++;
        }
        if (!empty($this->blood_group)) {
            $filledFields++;
        }
        if (!empty($this->date_of_birth)) {
            $filledFields++;
        }
        if (!empty($this->address)) {
            $filledFields++;
        }
        if (!empty($this->gender)) {
            $filledFields++;
        }

        // Medical Records (8 fields)
        if (!empty($this->blood_pressure)) {
            $filledFields++;
        }
        if (!empty($this->height)) {
            $filledFields++;
        }
        if (!empty($this->weight)) {
            $filledFields++;
        }
        if (!empty($this->spo2)) {
            $filledFields++;
        }
        if (!empty($this->blood_glucose)) {
            $filledFields++;
        }
        if (!empty($this->bmi)) {
            $filledFields++;
        }
        if (!empty($this->bmp)) {
            $filledFields++;
        }
        if (!empty($this->temperature)) {
            $filledFields++;
        }

        return min(100, round(($filledFields / $totalFields) * 100));
    }

    public function getGeneralInfoCompletedProperty()
    {
        return !empty($this->full_name) && !empty($this->email) && (!empty($this->avatar) || !empty($this->uploadedAvatar));
    }

    public function getPersonalInfoCompletedProperty()
    {
        return !empty($this->phone) && !empty($this->blood_group) && !empty($this->date_of_birth) && !empty($this->address) && !empty($this->gender);
    }

    public function getMedicalRecordsCompletedProperty()
    {
        // At least 5 key medical fields should be filled
        $filledCount = 0;
        if (!empty($this->blood_pressure)) $filledCount++;
        if (!empty($this->height)) $filledCount++;
        if (!empty($this->weight)) $filledCount++;
        if (!empty($this->spo2)) $filledCount++;
        if (!empty($this->blood_glucose)) $filledCount++;
        if (!empty($this->bmi)) $filledCount++;
        if (!empty($this->bmp)) $filledCount++;
        if (!empty($this->temperature)) $filledCount++;
        
        return $filledCount >= 5;
    }

    public function render()
    {
        return view('livewire.admin.patient.create-patient-component')->layout('livewire.admin.layouts.base');
    }
}
