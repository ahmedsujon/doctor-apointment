<?php

namespace App\Livewire\Admin\Users;

use App\Models\User;
use App\Models\Admin;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\WithFileUploads;

class UserOverviewComponent extends Component
{
    use WithPagination, WithFileUploads;
    public $searchTerm, $sortingValue = 10, $delete_id, $edit_id, $roles, $all_ids = [];
    public $selectAll = false, $selected_ids = [];
    public $user;

    public function mount($id)
    {
        $this->user = User::findOrFail($id);
    }

    public function render()
    {
        // Base query with search
        $query = User::where('full_name', 'like', '%' . $this->searchTerm . '%');

        // Paginated All Users
        $all_users = $query->paginate($this->sortingValue);

        // Patients (assuming role = 'patient')
        $patients = User::where('role', 'patient')
            ->where('full_name', 'like', '%' . $this->searchTerm . '%')
            ->paginate($this->sortingValue, ['*'], 'patients_page');

        // Doctors (assuming role = 'doctor')
        $doctors = User::where('role', 'doctor')
            ->where('full_name', 'like', '%' . $this->searchTerm . '%')
            ->paginate($this->sortingValue, ['*'], 'doctors_page');

        $admins = Admin::where('name', 'like', '%' . $this->searchTerm . '%')
            ->paginate($this->sortingValue, ['*'], 'admin_page');

        // Counts (no pagination, just totals)
        $totalUsers   = User::count();
        $totalPatients = User::where('role', 'patient')->count();
        $totalDoctors = User::where('role', 'doctor')->count();
        $totalAdmins  = Admin::count();

        // Dispatch event for scripts reload
        $this->dispatch('reload_scripts');

        return view('livewire.admin.users.user-overview-component', [
            'all_users' => $all_users,
            'patients' => $patients,
            'doctors' => $doctors,
            'admins' => $admins,
            'totalUsers'    => $totalUsers,
            'totalPatients' => $totalPatients,
            'totalDoctors'  => $totalDoctors,
            'totalAdmins'   => $totalAdmins,
            'user' => $this->user,
        ])->layout('livewire.admin.layouts.base');
    }
}
