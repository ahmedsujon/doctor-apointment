<?php

namespace App\Livewire\App\Web\Booking;

use App\Models\Schedule;
use App\Models\SchedulePeriod;
use App\Models\ScheduleSlot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('livewire.app.web.layouts.base')]
class DateSlotComponent extends Component
{
    public ?User $doctor = null;
    public ?Schedule $schedule = null;
    public array $datePickerConfig = [];
    public array $slots = [];
    public ?string $selectedDate = null;
    public ?string $initialSelectableDate = null;
    public string $timeFormat = '12h';
    public ?int $selectedSlotId = null;

    public $doctorInfo, $scheduleInfo, $attendType = 'inperson', $timezone = 'UTC', $selectedTimezoneDisplay = 'UTC', $type, $user_id, $cDoctors = [], $selectedDateFull = null, $targetDate, $patientInfo;
    public function mount(string $type, int $user_id): void
    {
        if ($type == 'd') {
            $doctorId = $user_id;
            $this->type = 'd';
            $hasSchedule = Schedule::where('user_id', $doctorId)->exists();
            if (!$hasSchedule) {
                abort(404);
            }
        } else {
            $cDoctors = User::where('users.clinic_id', $user_id)
                ->where('users.role', 'doctor')
                ->join('schedules', 'users.id', '=', 'schedules.user_id')
                ->select('users.*')
                ->get();

            if ($cDoctors->isEmpty()) {
                abort(404);
            }

            $doctorId = $cDoctors->first()->id;
            $this->type = 'c';
            $this->cDoctors = $cDoctors;
        }
        $this->doctorInfo = User::find($doctorId);
        $this->scheduleInfo = Schedule::where('user_id', $doctorId)->orderByDesc('created_at')->first();

        $this->prepareScheduleData($doctorId);
        $this->initializeSelectedDate();

        $patientId = request()->get('patient_id');
        if ($patientId) {
            $this->patientInfo = User::find($patientId);
        } else {
            if (user() && user()->role == 'patient') {
                $this->patientInfo = user();
            }
        }
    }

    public function getSlots(string $date): void
    {
        if (!$this->schedule) {
            $this->slots = [];
            return;
        }

        try {
            $targetDate = Carbon::parse($date)->toDateString();
        } catch (\Throwable $th) {
            $this->slots = [];
            return;
        }

        $this->selectedDate = Carbon::parse($targetDate)->format('D d');
        $this->selectedDateFull = Carbon::parse($targetDate)->translatedFormat('d F, Y (l)');
        $this->targetDate = $targetDate;
        $this->loadSlotsForDate($targetDate);
    }

    public function setTimeFormat(string $timeFormat): void
    {
        $this->timeFormat = $timeFormat;
    }

    public function selectSlot(int $slotId): void
    {
        if ($this->selectedSlotId === $slotId) {
            $this->selectedSlotId = null;
        } else {
            $this->selectedSlotId = $slotId;
        }
    }

    public function setAttendType(string $attendType): void
    {
        $this->attendType = $attendType;
    }

    public function selectDoctor(int $doctorId): void
    {
        $this->doctorInfo = User::find($doctorId);
        if (!$this->doctorInfo) {
            return;
        }

        $this->scheduleInfo = Schedule::where('user_id', $doctorId)->orderByDesc('created_at')->first();
        $this->prepareScheduleData($doctorId);
        $this->initializeSelectedDate();

        $this->datePickerConfig['initialSelectableDate'] = $this->initialSelectableDate;

        // Dispatch event with fresh config
        $this->dispatch('doctor-changed', config: $this->datePickerConfig);
    }

    public function setTimezone(string $timezone): void
    {
        $this->timezone = $timezone;
        $this->selectedTimezoneDisplay = $timezone;
    }

    public function submitScheduleSelection()
    {
        $this->validate([
            'selectedSlotId' => 'required|exists:schedule_slots,id',
            'targetDate' => 'required|date',
        ], [
            'selectedSlotId.required' => 'The slot field is required.',
            'selectedSlotId.exists' => 'The selected slot is invalid.',
            'targetDate.required' => 'The date field is required.',
            'targetDate.date' => 'The date field is invalid.',
        ]);

        $doctorId = $this->doctorInfo->id;
        $scheduleId = $this->scheduleInfo->id;
        $slotId = $this->selectedSlotId;
        $dateFull = $this->selectedDateFull;
        $targetDate = $this->targetDate;
        $attendType = $this->attendType;
        $timezone = $this->timezone;

        session()->put('doctorId', $doctorId);
        session()->put('scheduleId', $scheduleId);
        session()->put('slotId', $slotId);
        session()->put('date', $dateFull);
        session()->put('targetDate', $targetDate);
        session()->put('attendType', $attendType);
        session()->put('timezone', $timezone);

        if ($this->patientInfo) {
            return redirect()->route('bookAppointmentPersonalInfo', ['type' => $this->type, 'user_id' => $doctorId, 'patient_id' => $this->patientInfo->id]);
        } else {
            return redirect()->route('bookAppointmentPersonalInfo', ['type' => $this->type, 'user_id' => $doctorId]);
        }
    }

    public function render()
    {
        return view('livewire.app.web.booking.date-slot-component');
    }

    protected function prepareScheduleData(?int $doctorId = null): void
    {
        $this->schedule = Schedule::query()
            ->when($doctorId, fn($query) => $query->where('user_id', $doctorId))
            ->orderByDesc('created_at')
            ->first();

        if (!$this->schedule) {
            $this->datePickerConfig = $this->fallbackConfig();
            return;
        }

        $this->doctor = User::find($this->schedule->user_id);
        $this->datePickerConfig = $this->buildDatePickerConfig($this->schedule);
    }

    protected function fallbackConfig(): array
    {
        return [
            'timezone'                  => config('app.timezone', 'UTC'),
            'allowPreviousMonths'       => false,
            'allowPreviousDates'        => false,
            'preSelectedDatesClickable' => false,
            'disabledWeekdays'          => [],
            'preSelectedDates'          => [],
            'disabledDates'             => [],
            'disabledDateRanges'        => [],
            'initialSelectableDate'     => null,
        ];
    }

    protected function buildDatePickerConfig(Schedule $schedule): array
    {
        $config = $this->fallbackConfig();

        $config['disabledWeekdays'] = $this->decodeWeekdays($schedule->weekdays);

        $slotStats = $this->getSlotStatistics($schedule->id);
        $config['preSelectedDates'] = $this->fetchPeriodDates($slotStats['fullyBooked']);

        $inactiveDates = $this->fetchPeriodDates($slotStats['inactive']);
        [$singleDisabledDates, $disabledRanges] = $this->splitDatesIntoSinglesAndRanges($inactiveDates);

        $config['disabledDates'] = $singleDisabledDates;
        $config['disabledDateRanges'] = $disabledRanges;
        $config['initialSelectableDate'] = $this->initialSelectableDate;

        return $config;
    }

    protected function initializeSelectedDate(): void
    {
        if (!$this->schedule) {
            $this->selectedDate = null;
            return;
        }

        $initialDate = $this->determineInitialSelectableDate();

        $this->initialSelectableDate = $initialDate;

        if (!$initialDate) {
            $this->selectedDate = null;
            $this->selectedDateFull = null;
            $this->targetDate = null;
            $this->slots = [];
            return;
        }

        $this->selectedDate = Carbon::parse($initialDate)->format('D d');
        $this->selectedDateFull = Carbon::parse($initialDate)->translatedFormat('d F, Y (l)');
        $this->targetDate = Carbon::parse($initialDate)->toDateString();
        $this->loadSlotsForDate($initialDate);
    }

    protected function determineInitialSelectableDate(): ?string
    {
        if (!$this->schedule) {
            return null;
        }

        $disabledWeekdays = $this->decodeWeekdays($this->schedule->weekdays);

        $periods = SchedulePeriod::where('schedule_id', $this->schedule->id)
            ->whereDate('date', '>=', Carbon::today()->toDateString())
            ->orderBy('date')
            ->get();

        foreach ($periods as $period) {
            $dayOfWeek = Carbon::parse($period->date)->dayOfWeek;

            if (in_array($dayOfWeek, $disabledWeekdays, true)) {
                continue;
            }

            return $period->date;
        }

        return null;
    }

    protected function loadSlotsForDate(string $date): void
    {
        $periodIds = SchedulePeriod::where('schedule_id', $this->schedule->id)
            ->whereDate('date', $date)
            ->pluck('id');

        if ($periodIds->isEmpty()) {
            $this->slots = [];
            return;
        }

        $this->slots = ScheduleSlot::whereIn('schedule_period_id', $periodIds)
            ->where('status', 1)
            ->orderBy('slot_start_time')
            ->get()
            ->map(function (ScheduleSlot $slot) {
                $start = Carbon::parse($slot->slot_start_time);
                $end = Carbon::parse($slot->slot_end_time);

                return [
                    'id'             => $slot->id,
                    'start_time'     => $start->toTimeString(),
                    'start_time_12h' => $start->format('g : i A'),
                    'start_time_24h' => $start->format('H:i'),
                    'end_time'       => $end->toTimeString(),
                    'end_time_12h'   => $end->format('g : i A'),
                    'end_time_24h'   => $end->format('H:i'),
                    'is_booked'      => (bool) $slot->is_booked,
                ];
            })
            ->values()
            ->all();
    }

    protected function decodeWeekdays(?string $weekdays): array
    {
        $decoded = json_decode($weekdays ?? '[]', true);

        if (!is_array($decoded)) {
            return [];
        }

        return array_values(array_filter($decoded, fn($value) => $value !== '' && $value !== null));
    }

    protected function getSlotStatistics(int $scheduleId): array
    {
        $stats = ScheduleSlot::select(
            'schedule_period_id',
            DB::raw('SUM(CASE WHEN status = 1 THEN 1 ELSE 0 END) as active_slots'),
            DB::raw('SUM(CASE WHEN status = 1 AND is_booked = 0 THEN 1 ELSE 0 END) as free_slots')
        )
            ->where('schedule_id', $scheduleId)
            ->groupBy('schedule_period_id')
            ->get();

        $fullyBooked = [];
        $inactive = [];

        foreach ($stats as $stat) {
            if ((int) $stat->active_slots === 0) {
                $inactive[] = $stat->schedule_period_id;
                continue;
            }

            if ((int) $stat->free_slots === 0) {
                $fullyBooked[] = $stat->schedule_period_id;
            }
        }

        return [
            'fullyBooked' => $fullyBooked,
            'inactive'    => $inactive,
        ];
    }

    protected function fetchPeriodDates(array $periodIds): array
    {
        if (empty($periodIds)) {
            return [];
        }

        return SchedulePeriod::whereIn('id', $periodIds)
            ->pluck('date')
            ->filter()
            ->map(fn($date) => Carbon::parse($date)->toDateString())
            ->unique()
            ->values()
            ->all();
    }

    protected function splitDatesIntoSinglesAndRanges(array $dates): array
    {
        if (empty($dates)) {
            return [[], []];
        }

        sort($dates);

        $singles = [];
        $ranges = [];
        $rangeStart = $dates[0];
        $previous = $dates[0];

        for ($i = 1, $count = count($dates); $i < $count; $i++) {
            $current = $dates[$i];

            if (Carbon::parse($current)->isSameDay(Carbon::parse($previous)->addDay())) {
                $previous = $current;
                continue;
            }

            if ($rangeStart === $previous) {
                $singles[] = $rangeStart;
            } else {
                $ranges[] = [
                    'from' => $rangeStart,
                    'to'   => $previous,
                ];
            }

            $rangeStart = $current;
            $previous = $current;
        }

        if ($rangeStart === $previous) {
            $singles[] = $rangeStart;
        } else {
            $ranges[] = [
                'from' => $rangeStart,
                'to'   => $previous,
            ];
        }

        return [$singles, $ranges];
    }
}
