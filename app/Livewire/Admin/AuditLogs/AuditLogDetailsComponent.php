<?php

namespace App\Livewire\Admin\AuditLogs;

use App\Models\User;
use Livewire\Component;

class AuditLogDetailsComponent extends Component
{

    public $user;

    public function mount($id)
    {
        $this->user = User::findOrFail($id);
    }

    public function render()
    {
        return view('livewire.admin.audit-logs.audit-log-details-component', ['user' => $this->user])->layout('livewire.admin.layouts.base');
    }
}
