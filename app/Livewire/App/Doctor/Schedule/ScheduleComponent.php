<?php

namespace App\Livewire\App\Doctor\Schedule;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Models\SchedulePeriod;

class ScheduleComponent extends Component
{
    public function mount()
    {
    }

    public function render()
    {
        // $userId = auth()->id();
        $formattedEvents = SchedulePeriod::where('user_id', authUserId())->get()
            ->map(function ($period) {
                $user = User::select('full_name', 'avatar')->where('id', $period->user_id)->first();
                return [
                    'id' => $period->id,
                    'title' => $user->full_name ?? '---',
                    'start' => Carbon::parse($period->date)->format('Y-m-d') . 'T' . Carbon::parse($period->start)->format('H:i:s'),
                    'end' => Carbon::parse($period->date)->format('Y-m-d') . 'T' . Carbon::parse($period->end)->format('H:i:s'),
                    'url' => route('doctor.scheduleDetails', ['schedule_id' => $period->id]),
                    // 'textColor'       => "#011C28",
                    // 'borderColor'     => "#86EFAC",
                    // 'backgroundColor' => "#BBF7D0",
                    'extendedProps' => [
                        'avatar' => $user->avatar ? url('/') . '/' . $user->avatar : null,
                        'icon' => null,
                    ],
                ];
            })
            ->toArray();

        $formattedEvents = json_encode($formattedEvents, JSON_PRETTY_PRINT);
        // dd($formattedEvents);

        return view('livewire.app.doctor.schedule.schedule-component', ['events' => $formattedEvents])->layout('livewire.app.doctor.layouts.base');
    }
}
