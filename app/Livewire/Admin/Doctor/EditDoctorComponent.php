<?php

namespace App\Livewire\Admin\Doctor;

use App\Models\User;
use Livewire\Component;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;

class EditDoctorComponent extends Component
{
    use WithFileUploads;
    public $full_name, $email, $phone, $role = 'doctor', $avatar, $cover, $uploadedAvatar, $uploadedCover, $designation_id, $department_id, $blood_group, $date_of_birth, $address, $gender, $bio, $year_of_experience, $services_offered, $expertise, $education, $insurance_accepted;

    public function mount($id)
    {
        $doctor = User::where('id', $id)->first();
        $this->full_name = $doctor->full_name;
        $this->email = $doctor->email;
        $this->phone = $doctor->phone;
        $this->designation_id = $doctor->designation_id;
        $this->department_id = $doctor->department_id;

        $this->uploadedAvatar = $doctor->avatar;
        $this->uploadedCover = $doctor->cover;

        $this->blood_group = $doctor->blood_group;
        $this->date_of_birth = $doctor->date_of_birth;
        $this->address = $doctor->address;
        $this->gender = $doctor->gender;

        $this->year_of_experience = $doctor->year_of_experience;
        $this->bio = $doctor->bio;
        $this->services_offered = $doctor->services_offered;
        $this->expertise = $doctor->expertise;
        $this->education = $doctor->education;
        $this->insurance_accepted = $doctor->insurance_accepted;
    }

    public function updated($field)
    {
        $this->validateOnly($field, [
            'full_name'       => 'required|string|min:3|max:255',
            'email'           => 'required|email|unique:users,email',
            'phone'           => 'nullable',
            'role'            => 'required|in:patient,doctor',
        ]);
    }

    public function updateData()
    {
        $validated = $this->validate([
            'full_name'       => 'required|string|min:3|max:255',
            'phone'           => 'nullable|string|max:50',
        ]);

        $data = User::where('email', $this->email)->first();
        $data->full_name = $this->full_name;
        $data->phone = $this->phone;
        $data->designation_id = $this->designation_id;
        $data->department_id = $this->department_id;

        $data->blood_group = $this->blood_group;
        $data->date_of_birth = $this->date_of_birth;
        $data->address = $this->address;
        $data->gender = $this->gender;

        $data->year_of_experience = $this->year_of_experience;
        $data->bio = $this->bio;
        $data->services_offered = $this->services_offered;
        $data->expertise = $this->expertise;
        $data->education = $this->education;
        $data->insurance_accepted = $this->insurance_accepted;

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
        $this->dispatch('success', ['message' => 'Doctor updated successfully!']);
    }

    public function render()
    {
        $designations = Designation::orderBy('designation_name', 'ASC')->get();
        return view('livewire.admin.doctor.edit-doctor-component', [
            'designations' => $designations,
        ])->layout('livewire.admin.layouts.base');
    }
}
