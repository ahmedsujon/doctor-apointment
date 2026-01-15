<?php

namespace App\Livewire\App\Doctor\Schedule;

use Livewire\Component;
use App\Models\ScheduleSlot;
use App\Models\SchedulePeriod;

class ScheduleDetailsComponent extends Component
{
    public $scheduleId, $scheduleData;
    public function mount($schedule_id)
    {
        $this->scheduleId = $schedule_id;

        $schedulePeriod = SchedulePeriod::find($this->scheduleId);
        if (!$schedulePeriod) {
            session()->flash('error', 'Schedule data not available.');
            return redirect()->route('admin.schedules');
        }

        $this->scheduleData = $schedulePeriod;
    }

    public function changeSlotStatus($slotId)
    {
        $slot = ScheduleSlot::find($slotId);
        if ($slot) {
            $slot->status = $slot->status == 1 ? 0 : 1;
            $slot->save();

            $this->dispatch('success', ['message' => 'Slot status updated successfully.']);
        } else {
            $this->dispatch('error', ['message' => 'Slot not found.']);
        }
    }

    public function render()
    {
        $slots = ScheduleSlot::where('schedule_period_id', $this->scheduleId)->get();

        return view('livewire.app.doctor.schedule.schedule-details-component', ['slots' => $slots])->layout('livewire.app.doctor.layouts.base');
    }
}
