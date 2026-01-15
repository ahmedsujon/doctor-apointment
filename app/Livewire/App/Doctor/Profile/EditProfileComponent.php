<?php

namespace App\Livewire\App\Doctor\Profile;

use App\Models\User;
use Livewire\Component;
use Illuminate\Support\Str;
use Livewire\WithFileUploads;
use Illuminate\Support\Facades\Hash;

class EditProfileComponent extends Component
{
    use WithFileUploads;
    public $id, $full_name, $email, $phone, $role = 'doctor', $avatar, $cover, $uploadedAvatar, $uploadedCover, $designation_id, $blood_group, $date_of_birth, $specialization, $address, $gender, $bio, $year_of_experience, $services_offered, $expertise, $education, $insurance_accepted, $created_at, $status;

    public function mount()
    {
        $user = User::where('id', authUserId())->first();
        $this->id = $user->id;
        $this->full_name = $user->full_name;
        $this->email = $user->email;
        $this->phone = $user->phone;
        $this->uploadedAvatar = $user->avatar;
        $this->uploadedCover = $user->cover;

        $this->blood_group = $user->blood_group;
        $this->date_of_birth = $user->date_of_birth;
        $this->address = $user->address;
        $this->gender = $user->gender ?? 'male';

        $this->year_of_experience = $user->year_of_experience;
        $this->specialization = $user->specialization;
        $this->services_offered = $user->services_offered;
        $this->expertise = $user->expertise;
        $this->education = $user->education;
        $this->insurance_accepted = $user->insurance_accepted;
        $this->created_at = $user->created_at;
        $this->bio = $user->bio;
        $this->status = $user->status;
    }

    public function updated($field)
    {
        $this->validateOnly($field, [
            'full_name'       => 'required|string|min:3|max:255',
            'email'           => 'required|email|unique:users,email,' . $this->id,
            'phone'           => 'nullable|string|max:50',
            'role'            => 'required|in:patient,doctor',

            'avatar'          => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'cover'           => 'nullable|file|mimes:jpg,jpeg,png,webp|max:8192',

            'blood_group'     => 'nullable',
            'date_of_birth'   => 'nullable|date|before:today',
            'address'         => 'nullable|string|max:500',
            'gender'          => 'nullable|in:male,female,other',

            'specialization'  => 'nullable|string|max:255',
            'year_of_experience' => 'nullable|string|max:50',
            'bio'             => 'nullable|string|max:1000',
            'services_offered' => 'nullable|string|max:1000',
            'expertise'       => 'nullable|string|max:1000',
            'education'       => 'nullable|string|max:1000',
            'insurance_accepted' => 'nullable|string|max:1000',
        ]);
    }

    public function updateData()
    {
        $validated = $this->validate([
            'full_name'       => 'required|string|min:3|max:255',
            'email'           => 'required|email|unique:users,email,' . $this->id,
            'phone'           => 'nullable|string|max:50',
            'avatar'          => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
            'cover'           => 'nullable|file|mimes:jpg,jpeg,png,webp|max:8192',
            'blood_group'     => 'nullable',
            'date_of_birth'   => 'nullable|date|before:today',
            'address'         => 'nullable|string|max:500',
            'gender'          => 'nullable|in:male,female,other',
            'specialization'  => 'nullable|string|max:255',
            'year_of_experience' => 'nullable|string|max:50',
            'bio'             => 'nullable|string|max:1000',
            'services_offered' => 'nullable|string|max:1000',
            'expertise'       => 'nullable|string|max:1000',
            'education'       => 'nullable|string|max:1000',
            'insurance_accepted' => 'nullable|string|max:1000',
        ]);

        $data = User::find($this->id);
        if (!$data) {
            $this->dispatch('error', ['message' => 'User not found.']);
            return;
        }

        $data->full_name      = $this->full_name;
        $data->email          = $this->email;
        $data->phone          = $this->phone;
        $data->role           = $this->role;

        $data->blood_group    = $this->blood_group;
        $data->date_of_birth  = $this->date_of_birth;
        $data->address        = $this->address;
        $data->gender         = $this->gender;

        $data->bio            = $this->bio;
        $data->year_of_experience = $this->year_of_experience;
        $data->specialization = $this->specialization;
        $data->services_offered   = $this->services_offered;
        $data->expertise         = $this->expertise;
        $data->education         = $this->education;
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
        
        // Update uploaded paths after save
        if ($this->avatar) {
            $this->uploadedAvatar = $data->avatar;
        }
        if ($this->cover) {
            $this->uploadedCover = $data->cover;
        }
        
        $this->dispatch('success', ['message' => 'Profile updated successfully!']);
    }

    public function calculateProfileCompletion()
    {
        $fields = [
            'full_name' => !empty($this->full_name),
            'email' => !empty($this->email),
            'phone' => !empty($this->phone),
            'avatar' => !empty($this->uploadedAvatar),
            'cover' => !empty($this->uploadedCover),
            'blood_group' => !empty($this->blood_group),
            'date_of_birth' => !empty($this->date_of_birth),
            'address' => !empty($this->address),
            'gender' => !empty($this->gender),
            'specialization' => !empty($this->specialization),
            'year_of_experience' => !empty($this->year_of_experience),
            'bio' => !empty($this->bio),
            'services_offered' => !empty($this->services_offered),
            'expertise' => !empty($this->expertise),
            'education' => !empty($this->education),
            'insurance_accepted' => !empty($this->insurance_accepted),
        ];

        $completedFields = count(array_filter($fields));
        $totalFields = count($fields);
        $percentage = $totalFields > 0 ? round(($completedFields / $totalFields) * 100) : 0;

        return [
            'percentage' => $percentage,
            'completedFields' => $completedFields,
            'totalFields' => $totalFields,
        ];
    }

    public function isGeneralInfoComplete()
    {
        return !empty($this->full_name) && !empty($this->email) && !empty($this->phone) && !empty($this->uploadedAvatar) && !empty($this->uploadedCover);
    }

    public function isPersonalInfoComplete()
    {
        return !empty($this->blood_group) && !empty($this->date_of_birth) && !empty($this->address) && !empty($this->gender);
    }

    public function isProfessionalInfoComplete()
    {
        return !empty($this->specialization) && !empty($this->year_of_experience) && !empty($this->bio) && !empty($this->services_offered) && !empty($this->expertise) && !empty($this->education) && !empty($this->insurance_accepted);
    }

    public function render()
    {
        $profileCompletion = $this->calculateProfileCompletion();
        $generalInfoComplete = $this->isGeneralInfoComplete();
        $personalInfoComplete = $this->isPersonalInfoComplete();
        $professionalInfoComplete = $this->isProfessionalInfoComplete();

        return view('livewire.app.doctor.profile.edit-profile-component', [
            'profileCompletion' => $profileCompletion,
            'generalInfoComplete' => $generalInfoComplete,
            'personalInfoComplete' => $personalInfoComplete,
            'professionalInfoComplete' => $professionalInfoComplete,
        ])->layout('livewire.app.doctor.layouts.base');
    }
}
