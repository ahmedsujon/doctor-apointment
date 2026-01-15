<?php

namespace App\Livewire\App\Patient\Settings;

use Livewire\Component;
use App\Models\SystemConfiguration;

class NotificationsComponent extends Component
{

    public $notification;
    public function mount()
    {
        $notification = SystemConfiguration::where('user_id', authUserId())->first();
        if (! $notification) {
            $notification          = new SystemConfiguration();
            $notification->user_id = authUserId();
            $notification->save();
        }
        $this->notification = $notification;
    }

    //Update role Status
    public function changeStatus($type)
    {
        $notification = SystemConfiguration::where('user_id', authUserId())->first();
        if (! $notification) {
            $notification          = new SystemConfiguration();
            $notification->user_id = authUserId();
        }
        $notification->{$type} = $notification->{$type} ? 0 : 1;
        $notification->save();

        $this->dispatch('success', ['message' => 'Status changed successfully.']);
    }

    public function render()
    {
        return view('livewire.app.patient.settings.notifications-component')->layout('livewire.app.patient.layouts.base');
    }
}
