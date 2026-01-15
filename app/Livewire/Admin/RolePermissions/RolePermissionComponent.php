<?php

namespace App\Livewire\Admin\RolePermissions;

use App\Models\Role;
use Livewire\Component;
use Livewire\WithPagination;

class RolePermissionComponent extends Component
{
    use WithPagination;
    public $name, $description, $edit_id;

    public function storeData()
    {
        $validated = $this->validate([
            'name'       => 'required|string|min:3|max:255',
        ]);

        $data = new Role();
        $data->name         = $this->name;
        $data->description  = $this->description;

        $data->save();
        $this->dispatch('closeModal');
        $this->dispatch('success', ['message' => 'Role added successfully!']);
    }

    public function editData($id)
    {
        $data = Role::find($id);
        $this->name = $data->name;
        $this->description = $data->description;
        $this->edit_id = $data->id;
        $this->dispatch('showEditModal');
    }

    //Update role Status
    public function changeStatus($id, $status)
    {
        $role = Role::find($id);
        $role->status = $status;
        $role->save();
        $this->dispatch('success', ['message' => 'Role status changed successfully.']);
    }


    public function render()
    {
        $roles = Role::paginate(10);

        return view('livewire.admin.role-permissions.role-permission-component', ['roles' => $roles])->layout('livewire.admin.layouts.base');
    }
}
