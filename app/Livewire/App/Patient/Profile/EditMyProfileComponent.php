<?php

namespace App\Livewire\App\Patient\Profile;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class EditMyProfileComponent extends Component
{
    use WithFileUploads;
    public $full_name, $email, $phone, $password, $role = 'patient', $avatar, $cover, $uploadedAvatar, $uploadedCover, $specialization, $blood_group, $date_of_birth, $address, $gender, $blood_pressure, $height, $weight, $spo2, $blood_glucose, $bmi, $bmp, $temperature;

    public function mount()
    {
        $patient = User::where('id', authUserId())->first();
        $this->full_name = $patient->full_name;
        $this->email = $patient->email;
        $this->phone = $patient->phone;
        $this->uploadedAvatar = $patient->avatar;
        $this->uploadedCover = $patient->cover;

        // Extract blood group value from JSON if stored as JSON
        $bloodGroup = $patient->blood_group;
        if ($bloodGroup && is_string($bloodGroup)) {
            $decoded = json_decode($bloodGroup, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($decoded['value'])) {
                $bloodGroup = $decoded['value'];
            }
        }
        $this->blood_group = $bloodGroup;
        
        $this->date_of_birth = $patient->date_of_birth;
        $this->address = $patient->address;
        $this->gender = $patient->gender;

        $this->blood_pressure = $patient->blood_pressure;
        $this->height = $patient->height;
        $this->weight = $patient->weight;
        $this->spo2 = $patient->spo2;
        $this->blood_glucose = $patient->blood_glucose;
        $this->bmi = $patient->bmi;
        $this->bmp = $patient->bmp;
        $this->temperature = $patient->temperature;
    }

    public function updated($field)
    {
        $userId = authUserId();
        $this->validateOnly($field, [
            'full_name'       => 'required|string|min:3|max:255',
            'email'           => 'required|email|unique:users,email,' . $userId,
            'phone'           => 'nullable|string|max:50',
            'password'        => 'nullable|string|min:8|max:100',
            'role'            => 'required|in:patient,doctor',

            'avatar'          => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'cover'           => 'nullable|file|mimes:jpg,jpeg,png,webp|max:8192',

            'blood_group'     => 'nullable',
            'date_of_birth'   => 'nullable|date|before:today',
            'address'         => 'nullable|string|max:500',
            'gender'          => 'nullable|in:male,female,other',

            'blood_pressure'  => 'nullable|numeric|min:0|max:300',
            'height'          => 'nullable|string|max:50',
            'weight'          => 'nullable|numeric|min:0|max:500',
            'spo2'            => 'nullable|numeric|min:0|max:100',
            'blood_glucose'   => 'nullable|numeric|min:0|max:1000',
            'bmi'             => 'nullable|numeric|min:0|max:100',
            'bmp'             => 'nullable|numeric|min:0|max:300',
            'temperature'     => 'nullable|numeric|min:0|max:150',
        ]);
    }

    public function updateData()
    {
        $userId = authUserId();
        $validated = $this->validate([
            'full_name'       => 'required|string|min:3|max:255',
            'email'           => 'required|email|unique:users,email,' . $userId,
            'phone'           => 'nullable|string|max:50',
            'password'        => 'nullable|string|min:8|max:100',
            'avatar'          => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'cover'           => 'nullable|file|mimes:jpg,jpeg,png,webp|max:8192',
            'blood_group'    => 'nullable',
            'date_of_birth'   => 'nullable|date|before:today',
            'address'         => 'nullable|string|max:500',
            'gender'          => 'nullable|in:male,female,other',
            'blood_pressure'  => 'nullable|numeric|min:0|max:300',
            'height'          => 'nullable|string|max:50',
            'weight'          => 'nullable|numeric|min:0|max:500',
            'spo2'            => 'nullable|numeric|min:0|max:100',
            'blood_glucose'   => 'nullable|numeric|min:0|max:1000',
            'bmi'             => 'nullable|numeric|min:0|max:100',
            'bmp'             => 'nullable|numeric|min:0|max:300',
            'temperature'     => 'nullable|numeric|min:0|max:150',
        ]);

        $data = User::where('id', $userId)->first();
        $data->full_name      = $this->full_name;
        $data->email          = $this->email;
        $data->phone          = $this->phone ?? null;
        
        // Only update password if provided
        if ($this->password) {
            $data->password = Hash::make($this->password);
        }

        // Extract value from JSON if Choices.js wrapped it
        $bloodGroup = $this->blood_group ?? null;
        if ($bloodGroup && is_string($bloodGroup)) {
            // Check if it's JSON format from Choices.js
            $decoded = json_decode($bloodGroup, true);
            if (json_last_error() === JSON_ERROR_NONE && isset($decoded['value'])) {
                $bloodGroup = $decoded['value'];
            }
        }
        $data->blood_group = $bloodGroup;
        $data->date_of_birth  = $this->date_of_birth ?? null;
        $data->address        = $this->address ?? null;
        $data->gender         = $this->gender ?? null;

        $data->blood_pressure = $this->blood_pressure ?? null;
        $data->height         = $this->height ?? null;
        $data->weight         = $this->weight ?? null;
        $data->spo2           = $this->spo2 ?? null;
        $data->blood_glucose  = $this->blood_glucose ?? null;
        $data->bmi            = $this->bmi ?? null;
        $data->bmp            = $this->bmp ?? null;
        $data->temperature    = $this->temperature ?? null;

        if ($this->avatar) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->avatar->getClientOriginalExtension();
            $path         = $this->avatar->storeAs('user-images', $fName, 'public_path');
            $data->avatar = 'uploads/' . $path;
            $this->uploadedAvatar = $data->avatar;
        }

        if ($this->cover) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->cover->getClientOriginalExtension();
            $path         = $this->cover->storeAs('user-images', $fName, 'public_path');
            $data->cover = 'uploads/' . $path;
            $this->uploadedCover = $data->cover;
        }

        $data->save();
        $this->dispatch('success', ['message' => 'Profile updated successfully!']);
    }

    public function getProfileCompletionProperty()
    {
        $fields = [
            'general' => [
                'full_name' => $this->full_name,
                'email' => $this->email,
            ],
            'personal' => [
                'phone' => $this->phone,
                'blood_group' => $this->blood_group,
                'date_of_birth' => $this->date_of_birth,
                'address' => $this->address,
                'gender' => $this->gender,
            ],
            'medical' => [
                'blood_pressure' => $this->blood_pressure,
                'height' => $this->height,
                'weight' => $this->weight,
                'spo2' => $this->spo2,
                'blood_glucose' => $this->blood_glucose,
                'bmi' => $this->bmi,
                'bmp' => $this->bmp,
                'temperature' => $this->temperature,
            ],
        ];

        $totalFields = 0;
        $filledFields = 0;
        $sectionCompletion = [];

        foreach ($fields as $section => $sectionFields) {
            $sectionTotal = count($sectionFields);
            $sectionFilled = 0;
            
            foreach ($sectionFields as $field => $value) {
                $totalFields++;
                if (!empty($value)) {
                    $filledFields++;
                    $sectionFilled++;
                }
            }
            
            $sectionCompletion[$section] = [
                'completed' => $sectionFilled === $sectionTotal,
                'percentage' => $sectionTotal > 0 ? round(($sectionFilled / $sectionTotal) * 100) : 0,
            ];
        }

        $overallPercentage = $totalFields > 0 ? round(($filledFields / $totalFields) * 100) : 0;

        return [
            'overall' => $overallPercentage,
            'sections' => $sectionCompletion,
        ];
    }

    public function render()
    {
        return view('livewire.app.patient.profile.edit-my-profile-component')->layout('livewire.app.patient.layouts.base');
    }
}
