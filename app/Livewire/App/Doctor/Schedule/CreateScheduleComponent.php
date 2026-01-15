<?php

namespace App\Livewire\App\Doctor\Schedule;

use Carbon\Carbon;
use Livewire\Component;
use App\Models\Schedule;
use App\Models\ScheduleSlot;
use App\Models\SchedulePeriod;
use Illuminate\Support\Facades\Auth;

class CreateScheduleComponent extends Component
{
    public $availability;
    public $slot_duration = 30, $slot_gap = 5, $schedule_for = 1, $in_person = 1, $in_person_charge, $in_person_address, $virtual = 1, $virtual_charge, $virtual_address;
    public $schedule_message = null;
    public function mount()
    {
        $this->availability = [
            'monday'    => ['selected' => false, 'start' => '09:00', 'end' => '17:00', 'start_al' => null, 'end_al' => null],
            'tuesday'   => ['selected' => false, 'start' => '09:00', 'end' => '17:00', 'start_al' => null, 'end_al' => null],
            'wednesday' => ['selected' => false, 'start' => '09:00', 'end' => '17:00', 'start_al' => null, 'end_al' => null],
            'thursday'  => ['selected' => false, 'start' => '09:00', 'end' => '17:00', 'start_al' => null, 'end_al' => null],
            'friday'    => ['selected' => false, 'start' => '09:00', 'end' => '17:00', 'start_al' => null, 'end_al' => null],
            'saturday'  => ['selected' => false, 'start' => '09:00', 'end' => '17:00', 'start_al' => null, 'end_al' => null],
            'sunday'    => ['selected' => false, 'start' => '09:00', 'end' => '17:00', 'start_al' => null, 'end_al' => null],
        ];
        
        $this->checkExistingSchedule();
    }

    public $msDay = [];
    public function addMoreSlot($day)
    {
        if (in_array($day, $this->msDay)) {
            return;
        } else {
            $this->msDay[] = $day;
        }
    }
    public function removeSlot($day)
    {
        if (in_array($day, $this->msDay)) {
            $key = array_search($day, $this->msDay);
            unset($this->msDay[$key]);
            $this->msDay = array_values($this->msDay);
        }
    }

    public function updatedScheduleFor()
    {
        $this->checkExistingSchedule();
    }

    public function checkExistingSchedule()
    {
        $doctorId = Auth::id();
        
        // Get the last schedule period date for this doctor
        $lastPeriod = SchedulePeriod::where('user_id', $doctorId)
            ->orderBy('date', 'desc')
            ->first();

        if ($lastPeriod) {
            $lastDate = Carbon::parse($lastPeriod->date);
            $startDate = $lastDate->copy()->addDay();
            
            $months = is_numeric($this->schedule_for) ? (int) $this->schedule_for : 1;
            if ($months < 1) {
                $months = 1;
            }
            $endDate = $startDate->copy()->addMonths($months)->endOfMonth();
            
            $this->schedule_message = "As you have existing schedules, new schedule will be created from " . $startDate->format('F d, Y') . " to " . $endDate->format('F d, Y');
        } else {
            $this->schedule_message = null;
        }
    }

    public function submit()
    {
        $this->generateSchedule();
        
        session()->flash('success', 'Schedule created successfully!');
        return redirect()->route('doctor.doctorSchedule');
    }

    public function generateSchedule()
    {
        $doctorId = Auth::id();
        
        // Mapping of weekdays to numeric values
        $weekdaysMap = [
            'sunday'    => 0,
            'monday'    => 1,
            'tuesday'   => 2,
            'wednesday' => 3,
            'thursday'  => 4,
            'friday'    => 5,
            'saturday'  => 6,
        ];

        // Extract unselected weekdays
        $unselectedWeekdays = [];
        foreach ($this->availability as $day => $details) {
            if (!$details['selected']) {
                $unselectedWeekdays[] = $weekdaysMap[$day];
            }
        }

        if (empty($unselectedWeekdays)) {
            return;
        }

        $months = is_numeric($this->schedule_for) ? (int) $this->schedule_for : 1;
        if ($months < 1) {
            $months = 1;
        }
        
        // Check if there's an existing schedule and start from the next day
        $lastPeriod = SchedulePeriod::where('user_id', $doctorId)
            ->orderBy('date', 'desc')
            ->first();
        
        if ($lastPeriod) {
            $lastDate = Carbon::parse($lastPeriod->date);
            $startDt = $lastDate->copy()->addDay()->startOfDay();
        } else {
            $startDt = now()->startOfDay();
        }
        
        $endDt = $startDt->copy()->addMonths($months)->endOfMonth()->endOfDay();

        $startDate = Carbon::parse($startDt);
        $endDate = Carbon::parse($endDt);

        // Step 1: Create Schedule
        $schedule = new Schedule();
        $schedule->user_id = $doctorId;
        $schedule->duration = is_numeric($this->slot_duration) ? (int) $this->slot_duration : 30;
        $schedule->gap = is_numeric($this->slot_gap) ? (int) $this->slot_gap : 5;
        $schedule->year = now()->year;
        $schedule->weekdays = json_encode($unselectedWeekdays);
        $schedule->in_person = $this->in_person;
        $schedule->in_person_charge = $this->in_person_charge ?? 0;
        $schedule->in_person_address = $this->in_person_address;
        $schedule->virtual = $this->virtual;
        $schedule->virtual_charge = $this->virtual_charge ?? 0;
        $schedule->virtual_address = $this->virtual_address;
        $schedule->save();

        // Step 2: Generate Schedule Periods for Every Day in the Year
        while ($startDate->lte($endDate)) {
            $dayOfWeek = strtolower($startDate->format('l'));

            if (!empty($this->availability[$dayOfWeek]['selected'])) {
                $period = new SchedulePeriod();
                $period->user_id = $doctorId;
                $period->schedule_id = $schedule->id;
                $period->day_of_week = $dayOfWeek;
                $period->date = $startDate->toDateString();
                $period->start = $this->availability[$dayOfWeek]['start'] ?? null;
                $period->end = $this->availability[$dayOfWeek]['end'] ?? null;
                $period->start_al = $this->availability[$dayOfWeek]['start_al'] ?? null;
                $period->end_al = $this->availability[$dayOfWeek]['end_al'] ?? null;
                $period->save();

                if ($period->start && $period->end) {
                    $this->generateSlots($doctorId, $schedule->id, $period->id, $period->start, $period->end);
                }
                if ($period->start_al && $period->end_al) {
                    $this->generateSlots($doctorId, $schedule->id, $period->id, $period->start_al, $period->end_al);
                }
            }

            $startDate->addDay();
        }
    }

    private function generateSlots($doctorId, $schedule_id, $period_id, $start_time, $end_time)
    {
        $duration = is_numeric($this->slot_duration) ? (int) $this->slot_duration : 30;
        $gap = is_numeric($this->slot_gap) ? (int) $this->slot_gap : 5;

        $start = Carbon::parse($start_time);
        $end = Carbon::parse($end_time);

        while ($start->lt($end)) {
            $slot_end = (clone $start)->addMinutes($duration);

            if ($slot_end->gt($end)) {
                break;
            }

            $slot = new ScheduleSlot();
            $slot->user_id = $doctorId;
            $slot->schedule_id = $schedule_id;
            $slot->schedule_period_id = $period_id;
            $slot->slot_start_time = $start->toTimeString();
            $slot->slot_end_time = $slot_end->toTimeString();
            $slot->is_booked = false;
            $slot->save();

            $start = (clone $slot_end)->addMinutes($gap);
        }
    }

    public function render()
    {
        return view('livewire.app.doctor.schedule.create-schedule-component')->layout('livewire.app.doctor.layouts.base');
    }
}
