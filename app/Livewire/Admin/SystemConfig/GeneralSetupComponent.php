<?php

namespace App\Livewire\Admin\SystemConfig;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Support\Str;
use Livewire\WithPagination;
use Livewire\WithFileUploads;
use App\Models\SystemConfiguration;
use Illuminate\Support\Facades\Auth;

class GeneralSetupComponent extends Component
{
    use WithPagination, WithFileUploads;
    public $sortingValue = 20, $searchTerm;
    public $sortBy = 'created_at', $sortDirection = 'DESC';
    public $delete_id, $edit_id, $roles;
    public $name, $description, $icon, $uploadedIcon, $status;
    public $designation_name, $designation_description, $designation_icon, $uploadedDesignationIcon, $designation_status;
    public $clinic_name, $time_zone, $logo, $uploadedLogo, $bio, $address;

    public function mount()
    {
        $userId = Auth::id();
        $data = SystemConfiguration::where('user_id', $userId)->first();
        if ($data) {
            $this->clinic_name   = $data->clinic_name;
            $this->bio           = $data->bio;
            $this->address       = $data->address;
            $this->time_zone     = $data->time_zone;
            $this->uploadedLogo  = $data->logo;
        }
    }


    public function updated($field)
    {
        $this->validateOnly($field, [
            'clinic_name'       => 'required',
            'bio'            => 'nullable',
            'address'       => 'nullable',
            'time_zone'      => 'nullable',
        ]);
    }

    public function updateClinicData()
    {
        $validated = $this->validate([
            'clinic_name' => 'required',
            'bio'         => 'nullable',
            'address'     => 'nullable',
            'time_zone'   => 'nullable',
        ]);

        $data = SystemConfiguration::firstOrNew(['user_id' => authAdminId()]);

        $data->clinic_name = $this->clinic_name;
        $data->bio = $this->bio;
        $data->address = $this->address;
        $data->time_zone = $this->time_zone;

        if ($this->logo) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->logo->getClientOriginalExtension();
            $path = $this->logo->storeAs('clinic-images', $fName, 'public_path');
            $data->logo = 'uploads/' . $path;
        }

        $data->user_id = authAdminId();
        $data->save();

        $this->dispatch('success', ['message' => 'General Setup updated successfully!']);
    }


    public function storeDepartmentData()
    {
        $validated = $this->validate([
            'name'       => 'required',
        ]);

        $data = new Department();
        $data->name      = $this->name;
        $data->description = $this->description;

        if ($this->icon) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->icon->getClientOriginalExtension();
            $path = $this->icon->storeAs('icons', $fName, 'public_path');
            $data->icon = 'uploads/' . $path;
        }

        $data->save();
        $this->reset(['name', 'description', 'icon']);
        $this->dispatch('closeModal');
        $this->dispatch('success', ['message' => 'Department added successfully!']);
    }

    public function editDepartmentData($id)
    {
        $data = Department::where('id', $id)->first();
        $this->edit_id = $data->id;
        $this->name = $data->name;
        $this->description = $data->description;
        $this->uploadedIcon = $data->icon;
        $this->status = $data->status;
        $this->dispatch('openDepartmentEditModal');
    }

    public function updateDepartmentData()
    {
        $validated = $this->validate([
            'name'       => 'required',
        ]);

        $data = Department::where('id', $this->edit_id)->first();
        $data->name      = $this->name;
        $data->description = $this->description;

        if ($this->icon) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->icon->getClientOriginalExtension();
            $path = $this->icon->storeAs('icons', $fName, 'public_path');
            $data->icon = 'uploads/' . $path;
        }

        $data->status = $this->status;
        $data->save();
        $this->reset(['name', 'description', 'icon']);
        $this->dispatch('closeModal');
        $this->dispatch('success', ['message' => 'Department updated successfully!']);
    }

    public function storeDesignationData()
    {
        $validated = $this->validate([
            'designation_name'       => 'required',
        ]);

        $data = new Designation();
        $data->designation_name      = $this->designation_name;
        $data->designation_description = $this->designation_description;

        if ($this->designation_icon) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->designation_icon->getClientOriginalExtension();
            $path = $this->designation_icon->storeAs('icons', $fName, 'public_path');
            $data->designation_icon = 'uploads/' . $path;
        }
        $data->save();
        $this->dispatch('closeModal');
        $this->dispatch('success', ['message' => 'Designation added successfully!']);
    }

    public function editDesignationData($id)
    {
        $data = Designation::where('id', $id)->first();
        $this->edit_id = $data->id;
        $this->designation_name = $data->designation_name;
        $this->designation_description = $data->designation_description;
        $this->uploadedDesignationIcon = $data->designation_icon;
        $this->designation_status = $data->designation_status;
        $this->dispatch('openDesignationEditModal');
    }

    public function updateDesignationData()
    {
        $validated = $this->validate([
            'designation_name'       => 'required',
        ]);

        $data = Designation::where('id', $this->edit_id)->first();
        $data->designation_name      = $this->designation_name;
        $data->designation_description = $this->designation_description;
        $data->designation_status = $this->designation_status;
        if ($this->designation_icon) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->designation_icon->getClientOriginalExtension();
            $path = $this->designation_icon->storeAs('icons', $fName, 'public_path');
            $data->designation_icon = 'uploads/' . $path;
        }

        $data->save();
        $this->reset(['name', 'description', 'icon']);
        $this->dispatch('closeModal');
        $this->dispatch('success', ['message' => 'Designation updated successfully!']);
    }

    public function render()
    {
        $departments = Department::where('name', 'like', '%' . $this->searchTerm . '%')
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->sortingValue, ['*'], 'departmentsPage');

        $designations = Designation::where('designation_name', 'like', '%' . $this->searchTerm . '%')
            ->orderBy($this->sortBy, $this->sortDirection)
            ->paginate($this->sortingValue, ['*'], 'designationsPage');

        // Only dispatch once if really needed
        $this->dispatch('reload_scripts');

        return view('livewire.admin.system-config.general-setup-component', [
            'departments'   => $departments,
            'designations'  => $designations,
        ])->layout('livewire.admin.layouts.base');
    }
}
