<?php

namespace App\Livewire\Admin\Schedules;

use App\Models\SchedulePeriod;
use App\Models\User;
use Carbon\Carbon;
use Livewire\Component;

class ScheduleComponent extends Component
{
    public $doctors;
    public $doctorSearchTerm = '';
    public $selectedDoctorId = null;
    public $selectedDoctor = null;

    public function mount()
    {
        $this->loadDoctors();
        // Default to "All Doctors" (selectedDoctorId is null)
        $this->selectedDoctorId = null;
        $this->selectedDoctor = null;
    }

    public function selectDoctor($doctorId = '')
    {
        if ($doctorId === '' || $doctorId === null) {
            // Select "All Doctors"
            $this->selectedDoctorId = null;
            $this->selectedDoctor = null;
        } else {
            // Select specific doctor
            $this->selectedDoctorId = $doctorId;
            $this->selectedDoctor = User::find($doctorId);
        }
        $this->doctorSearchTerm = ''; // Reset search
        $this->loadDoctors(); // Reload to reset search results

        $this->dispatch('reloadCalendar');
    }

    public function loadDoctors()
    {
        $query = User::where('role', 'doctor')
            ->where('clinic_id', authAdminId());

        if ($this->doctorSearchTerm) {
            $query->where('full_name', 'like', '%' . $this->doctorSearchTerm . '%');
        }

        $this->doctors = $query->orderBy('full_name', 'asc')->get();
    }

    public function updatedDoctorSearchTerm()
    {
        $this->loadDoctors();
    }

    public function render()
    {
        $clinicId = authAdminId();
        if ($this->selectedDoctorId) {
            $doctorIds = [$this->selectedDoctorId];
        } else {
            $doctorIds = User::where('clinic_id', $clinicId)->where('role', 'doctor')->pluck('id')->toArray();
        }

        $formattedEvents = SchedulePeriod::whereIn('user_id', $doctorIds)->get()
            ->map(function ($period) {
                $user = User::select('full_name', 'avatar')->where('id', $period->user_id)->first();
                return [
                    'id'            => $period->id,
                    'title'         => $user->full_name ?? '---',
                    'start'         => Carbon::parse($period->date)->format('Y-m-d') . 'T' . Carbon::parse($period->start)->format('H:i:s'),
                    'end'           => Carbon::parse($period->date)->format('Y-m-d') . 'T' . Carbon::parse($period->end)->format('H:i:s'),
                    'url'           => route('admin.scheduleDetails', ['schedule_id' => $period->id]),
                    // 'textColor'       => "#011C28",
                    // 'borderColor'     => "#86EFAC",
                    // 'backgroundColor' => "#BBF7D0",
                    'extendedProps' => [
                        'avatar' => $user->avatar ? url('/') . '/' . $user->avatar : null,
                        'icon'   => null,
                    ],
                ];
            })
            ->toArray();

        $formattedEvents = json_encode($formattedEvents, JSON_PRETTY_PRINT);
        // dd($formattedEvents);

        $this->loadDoctors();

        // Reload selected doctor if it exists
        if ($this->selectedDoctorId && !$this->selectedDoctor) {
            $this->selectedDoctor = User::find($this->selectedDoctorId);
        }

        return view('livewire.admin.schedules.schedule-component', [
            'events'         => $formattedEvents,
            'doctors'        => $this->doctors,
            'selectedDoctor' => $this->selectedDoctor,
        ])->layout('livewire.admin.layouts.base');
    }
}
