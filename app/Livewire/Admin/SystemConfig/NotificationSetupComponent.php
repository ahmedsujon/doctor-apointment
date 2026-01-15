<?php

namespace App\Livewire\Admin\SystemConfig;

use Livewire\Component;
use App\Models\SystemConfiguration;
use Illuminate\Support\Facades\Auth;

class NotificationSetupComponent extends Component
{
    public $notification;
    public function mount()
    {
        $notification = SystemConfiguration::where('user_id', authAdminId())->first();
        if (! $notification) {
            $notification          = new SystemConfiguration();
            $notification->user_id = authAdminId();
            $notification->save();
        }
        $this->notification = $notification;
    }

    //Update role Status
    public function changeStatus($type)
    {
        $notification = SystemConfiguration::where('user_id', authAdminId())->first();
        if (! $notification) {
            $notification          = new SystemConfiguration();
            $notification->user_id = authAdminId();
        }
        $notification->{$type} = $notification->{$type} ? 0 : 1;
        $notification->save();

        $this->dispatch('success', ['message' => 'Status changed successfully.']);
    }

    public function render()
    {
        return view('livewire.admin.system-config.notification-setup-component')->layout('livewire.admin.layouts.base');
    }
}
