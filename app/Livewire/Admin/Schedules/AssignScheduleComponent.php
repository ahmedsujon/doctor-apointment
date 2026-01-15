<?php

namespace App\Livewire\Admin\Schedules;

use App\Models\User;
use Livewire\Component;
use Livewire\WithPagination;

class AssignScheduleComponent extends Component
{
    use WithPagination;
    public $searchTerm, $sortingValue = 10, $delete_id, $edit_id, $roles, $all_ids = [];

    public function render()
    {
        $doctors = User::where('role', 'doctor')->where('full_name', 'like', '%' . $this->searchTerm . '%')->paginate($this->sortingValue);
        $this->dispatch('reload_scripts');
        return view('livewire.admin.schedules.assign-schedule-component', ['doctors' => $doctors])->layout('livewire.admin.layouts.base');
    }
}
