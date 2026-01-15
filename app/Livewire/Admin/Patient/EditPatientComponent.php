<?php

namespace App\Livewire\Admin\Patient;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;

class EditPatientComponent extends Component
{
    use WithFileUploads;
    public $full_name, $email, $phone, $password, $role = 'patient', $avatar, $cover, $uploadedAvatar, $uploadedCover, $specialization, $blood_group, $date_of_birth, $address, $gender, $blood_pressure, $height, $weight, $spo2, $blood_glucose, $bmi, $bmp, $temperature;

    public function mount($id)
    {
        $patient = User::where('id', $id)->first();
        $this->full_name = $patient->full_name;
        $this->email = $patient->email;
        $this->phone = $patient->phone;
        $this->uploadedAvatar = $patient->avatar;
        $this->uploadedCover = $patient->cover;

        $this->blood_group = $patient->blood_group;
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

    public function updateData()
    {
        $validated = $this->validate([
            'full_name'       => 'required|string|min:3|max:255',
            'phone'           => 'nullable|string|max:50',
        ]);

        $data = User::where('email', $this->email)->first();
        $data->full_name      = $this->full_name;
        $data->email          = $this->email;
        $data->phone          = $this->phone;
        $data->role           = $this->role;
        $data->password       = Hash::make($this->password);

        $data->blood_group    = $this->blood_group;
        $data->date_of_birth  = $this->date_of_birth;
        $data->address        = $this->address;
        $data->gender         = $this->gender;

        $data->blood_pressure = $this->blood_pressure;
        $data->height         = $this->height;
        $data->weight         = $this->weight;
        $data->spo2           = $this->spo2;
        $data->blood_glucose  = $this->blood_glucose;
        $data->bmi            = $this->bmi;
        $data->bmp            = $this->bmp;
        $data->temperature    = $this->temperature;

        if ($this->avatar) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->avatar->getClientOriginalExtension();
            $path         = $this->avatar->storeAs('user-images', $fName, 'public_path');
            $data->avatar = 'uploads/' . $path;
        }

        if ($this->cover) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->cover->getClientOriginalExtension();
            $path         = $this->cover->storeAs('user-images', $fName, 'public_path');
            $data->cover = 'uploads/' . $path;
        }

        $data->save();
        $this->dispatch('success', ['message' => 'Patient updated successfully!']);
    }

    public function render()
    {
        return view('livewire.admin.patient.edit-patient-component')->layout('livewire.admin.layouts.base');
    }
}
