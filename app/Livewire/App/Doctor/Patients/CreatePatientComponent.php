<?php

namespace App\Livewire\App\Doctor\Patients;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Livewire\Component;
use Livewire\WithFileUploads;

class CreatePatientComponent extends Component
{
    use WithFileUploads;
    public $full_name, $email, $phone, $password, $role = 'patient', $avatar, $cover, $uploadedAvatar, $uploadeCover, $specialization, $blood_group, $date_of_birth, $address, $gender, $blood_pressure, $height, $weight, $spo2, $blood_glucose;

    public function getCompletionPercentageProperty()
    {
        $totalFields = 12; // Total number of fields to track
        $filledFields = 0;

        // General Info (2 required fields)
        if (!empty($this->full_name)) {
            $filledFields++;
        }

        if (!empty($this->email)) {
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

        // Medical Records (5 fields)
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

        return round(($filledFields / $totalFields) * 100);
    }

    public function getGeneralInfoCompletedProperty()
    {
        return !empty($this->full_name) && !empty($this->email);
    }

    public function getPersonalInfoCompletedProperty()
    {
        return !empty($this->phone) && !empty($this->gender);
    }

    public function getMedicalRecordsCompletedProperty()
    {
        return !empty($this->blood_pressure) || !empty($this->height) || !empty($this->weight) || !empty($this->spo2) || !empty($this->blood_glucose);
    }

    public function updated($field)
    {
        $this->validateOnly($field, [
            'full_name'      => 'required|string|min:3|max:255',
            'email'          => 'required|email|unique:users,email',
            'phone'          => 'nullable',
            'password'       => 'nullable|string|min:8|max:100',
            'role'           => 'required|in:patient,doctor',

            'avatar'         => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'cover'          => 'nullable|file|mimes:jpg,jpeg,png,webp|max:8192',

            'blood_group'    => 'nullable',
            'date_of_birth'  => 'nullable|date|before:today',
            'address'        => 'nullable',
            'gender'         => 'nullable',

            'blood_pressure' => 'nullable',
            'height'         => 'nullable',
            'weight'         => 'nullable',
            'spo2'           => 'nullable',
            'blood_glucose'  => 'nullable',
        ]);
    }

    public function storeData()
    {
        $validated = $this->validate([
            'full_name'      => 'required|string|min:3|max:255',
            'email'          => 'required|email|unique:users,email',
            'phone'          => 'nullable',
            'password'       => 'nullable|string|min:8|max:100',
            'role'           => 'required|in:patient,doctor',

            'avatar'         => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'cover'          => 'nullable|file|mimes:jpg,jpeg,png,webp|max:8192',

            'blood_group'    => 'nullable',
            'date_of_birth'  => 'nullable|date|before:today',
            'address'        => 'nullable',
            'gender'         => 'nullable',

            'blood_pressure' => 'nullable',
            'height'         => 'nullable',
            'weight'         => 'nullable',
            'spo2'           => 'nullable',
            'blood_glucose'  => 'nullable',
        ]);

        

        $user = new User();
        $user->doctor_id = user()->id;
        $user->full_name = $this->full_name;
        $user->email = $this->email;
        $user->phone = $this->phone ?? null;
        $user->role = $this->role;
        $user->password = Hash::make($this->password);

        $user->blood_group = $this->blood_group ?? null;
        $user->date_of_birth = $this->date_of_birth ?? null;
        $user->address = $this->address ?? null;
        $user->gender = $this->gender ?? null;

        $user->blood_pressure = $this->blood_pressure ?? null;
        $user->height = $this->height ?? null;
        $user->weight = $this->weight ?? null;
        $user->spo2 = $this->spo2 ?? null;
        $user->blood_glucose = $this->blood_glucose ?? null;

        if ($this->avatar) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->avatar->getClientOriginalExtension();
            $path = $this->avatar->storeAs('user-images', $fName, 'public_path');
            $user->avatar = 'uploads/' . $path;
        }

        if ($this->cover) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->cover->getClientOriginalExtension();
            $path = $this->cover->storeAs('user-images', $fName, 'public_path');
            $user->cover = 'uploads/' . $path;
        }

        $user->save();

        session()->flash('success', 'Patient added successfully!');
        return redirect()->route('doctor.doctorPatientList');
    }

    public function render()
    {
        return view('livewire.app.doctor.patients.create-patient-component')->layout('livewire.app.doctor.layouts.base');
    }
}
