<?php

namespace App\Livewire\Admin\Appointments;

use App\Models\Appointment;
use App\Models\Schedule;
use App\Models\SchedulePeriod;
use App\Models\ScheduleSlot;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Livewire\Component;
use Livewire\WithPagination;

class AppointmentComponent extends Component
{
    use WithPagination;
    public $id, $status, $searchTerm, $sortingValue = 10, $delete_id, $edit_id, $filter_status = 'pending';

    // Doctor filter properties
    public $doctors = [];
    public $doctorSearchTerm = '';
    public $selectedDoctorId = null;
    public $selectedDoctor = null;

    public $appointmentDetails;

    public function mount()
    {
        // If doctor_id is provided via query parameter, set it as selected
        $doctor_id = request()->query('doctor_id');
        if ($doctor_id) {
            $clinicId = authAdminId();
            $doctor = User::where('role', 'doctor')
                ->where('clinic_id', $clinicId)
                ->find($doctor_id);
            
            if ($doctor) {
                $this->selectedDoctorId = $doctor_id;
                $this->selectedDoctor = $doctor;
            }
        }
    }
    public function viewAppointmentDetails($id)
    {
        $this->appointmentDetails = Appointment::find($id);
    }

    public function changeStatus($id)
    {
        $appointment = Appointment::find($id);
        if (!$appointment) {
            $this->dispatch('error', ['message' => 'Appointment not found.']);
            return;
        }

        // Update appointment status
        $appointment->status = 'approved';
        $appointment->save();

        // Get patient and doctor information for email
        $patient = User::find($appointment->user_id);
        $doctor = User::find($appointment->doctor_id);

        // Send confirmation email to patient
        if ($patient && $patient->email) {
            $appointmentDate = Carbon::parse($appointment->date)->format('l, F j, Y');
            $appointmentTime = Carbon::parse($appointment->time)->format('g:i A');

            $emailData = [
                'patient_name'     => $patient->full_name ?? $appointment->name ?? 'Patient',
                'doctor_name'      => $doctor->full_name ?? 'Doctor',
                'appointment_date' => $appointmentDate,
                'appointment_time' => $appointmentTime,
                'attend_type'      => $appointment->attend_type,
                'visit_reason'     => $appointment->visit_reason,
            ];

            try {
                Mail::send('emails.appointment-confirmed', $emailData, function ($message) use ($patient) {
                    $message->to($patient->email)
                        ->subject('Appointment Confirmed - Doctor Appointment System');
                });
            } catch (\Exception $e) {
                // Log error but don't fail the confirmation operation
                \Log::error('Failed to send confirmation email: ' . $e->getMessage());
            }
        }

        // Reload appointment details to refresh the UI
        $this->viewAppointmentDetails($id);
        $this->dispatch('success', ['message' => 'Status changed successfully.']);
    }

    public function cancelAppointment($id)
    {
        $appointment = Appointment::find($id);
        if (!$appointment) {
            $this->dispatch('error', ['message' => 'Appointment not found.']);
            return;
        }

        if ($appointment->status === 'canceled' || $appointment->status === 'completed') {
            $this->dispatch('error', ['message' => 'Cannot cancel an appointment that is already ' . $appointment->status . '.']);
            return;
        }

        // Update appointment status
        $appointment->status = 'canceled';
        $appointment->save();

        // Get patient and doctor information for email
        $patient = User::find($appointment->user_id);
        $doctor = User::find($appointment->doctor_id);

        // Send cancellation email to patient
        if ($patient && $patient->email) {
            $appointmentDate = Carbon::parse($appointment->date)->format('l, F j, Y');
            $appointmentTime = Carbon::parse($appointment->time)->format('g:i A');

            $emailData = [
                'patient_name'     => $patient->full_name ?? $appointment->name ?? 'Patient',
                'doctor_name'      => $doctor->full_name ?? 'Doctor',
                'appointment_date' => $appointmentDate,
                'appointment_time' => $appointmentTime,
                'attend_type'      => $appointment->attend_type,
            ];

            try {
                Mail::send('emails.appointment-canceled', $emailData, function ($message) use ($patient) {
                    $message->to($patient->email)
                        ->subject('Appointment Canceled - Doctor Appointment System');
                });
            } catch (\Exception $e) {
                // Log error but don't fail the cancellation operation
                \Log::error('Failed to send cancellation email: ' . $e->getMessage());
            }
        }

        // Reload appointment details to refresh the UI
        $this->viewAppointmentDetails($id);
        $this->resetPage(); // Reset pagination to show updated list
        $this->dispatch('success', ['message' => 'Appointment canceled successfully.']);
    }

    public function completeAppointment($id)
    {
        $appointment = Appointment::find($id);
        if (!$appointment) {
            $this->dispatch('error', ['message' => 'Appointment not found.']);
            return;
        }

        if ($appointment->status === 'completed') {
            $this->dispatch('error', ['message' => 'Appointment is already completed.']);
            return;
        }

        if ($appointment->status === 'canceled' || $appointment->status === 'pending') {
            $this->dispatch('error', ['message' => 'Cannot complete an appointment that is ' . $appointment->status . '.']);
            return;
        }

        // Update appointment status
        $appointment->status = 'completed';
        $appointment->save();

        // Get patient and doctor information for email
        $patient = User::find($appointment->user_id);
        $doctor = User::find($appointment->doctor_id);

        // Send review request email to patient
        if ($patient && $patient->email) {
            $appointmentDate = Carbon::parse($appointment->date)->format('l, F j, Y');
            $appointmentTime = Carbon::parse($appointment->time)->format('g:i A');
            $reviewUrl = route('addReview', ['appointment_id' => $appointment->id]);

            $emailData = [
                'patient_name'     => $patient->full_name ?? $appointment->name ?? 'Patient',
                'doctor_name'      => $doctor->full_name ?? 'Doctor',
                'appointment_date' => $appointmentDate,
                'appointment_time' => $appointmentTime,
                'review_url'       => $reviewUrl,
            ];

            try {
                Mail::send('emails.appointment-review-request', $emailData, function ($message) use ($patient) {
                    $message->to($patient->email)
                        ->subject('Share Your Experience - Review Your Appointment');
                });
            } catch (\Exception $e) {
                // Log error but don't fail the completion operation
                \Log::error('Failed to send review request email: ' . $e->getMessage());
            }
        }

        // Reload appointment details to refresh the UI
        $this->viewAppointmentDetails($id);
        $this->resetPage();

        $this->dispatch('success', ['message' => 'Appointment marked as completed. Review request email sent to patient.']);
    }

    public function setFilterStatus($status)
    {
        $this->filter_status = $status;
        $this->resetPage();
    }

    // Doctor filter methods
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
        $this->resetPage();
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

    // Reschedule properties
    public $reschedule_id;
    public $rescheduleSchedule = null;
    public array $rescheduleDatePickerConfig = [];
    public array $rescheduleSlots = [];
    public ?string $rescheduleSelectedDate = null;
    public ?string $rescheduleInitialSelectableDate = null;
    public string $rescheduleTimeFormat = '12h';
    public ?int $rescheduleSelectedSlotId = null;
    public ?string $rescheduleTargetDate = null;

    public function rescheduleAppointment($id)
    {
        $this->reschedule_id = $id;
        $appointment = Appointment::find($id);
        if ($appointment) {
            $doctorId = $appointment->doctor_id;
            $this->prepareRescheduleScheduleData($doctorId);
            $this->initializeRescheduleSelectedDate();
        }

        // Dispatch event with config after data is ready
        $this->dispatch('openRescheduleModal', config: $this->rescheduleDatePickerConfig);
    }

    public function rescheduleGetSlots(string $date): void
    {
        if (!$this->rescheduleSchedule) {
            $this->rescheduleSlots = [];
            return;
        }

        try {
            $targetDate = Carbon::parse($date)->toDateString();
        } catch (\Throwable $th) {
            $this->rescheduleSlots = [];
            return;
        }

        $this->rescheduleSelectedDate = Carbon::parse($targetDate)->format('D d');
        $this->rescheduleTargetDate = $targetDate;
        $this->rescheduleLoadSlotsForDate($targetDate);
    }

    public function rescheduleSetTimeFormat(string $timeFormat): void
    {
        $this->rescheduleTimeFormat = $timeFormat;
    }

    public function rescheduleSelectSlot(int $slotId): void
    {
        if ($this->rescheduleSelectedSlotId === $slotId) {
            $this->rescheduleSelectedSlotId = null;
        } else {
            $this->rescheduleSelectedSlotId = $slotId;
        }
    }

    public function updateDepartmentData()
    {
        $this->validate([
            'rescheduleSelectedSlotId' => 'required|exists:schedule_slots,id',
            'rescheduleTargetDate'     => 'required|date',
        ], [
            'rescheduleSelectedSlotId.required' => 'Please select a time slot.',
            'rescheduleSelectedSlotId.exists'   => 'The selected slot is invalid.',
            'rescheduleTargetDate.required'     => 'Please select a date.',
            'rescheduleTargetDate.date'         => 'The date is invalid.',
        ]);

        $appointment = Appointment::find($this->reschedule_id);
        if (!$appointment) {
            $this->dispatch('error', ['message' => 'Appointment not found.']);
            return;
        }

        $slot = ScheduleSlot::find($this->rescheduleSelectedSlotId);
        if (!$slot) {
            $this->dispatch('error', ['message' => 'Slot not found.']);
            return;
        }

        $period = SchedulePeriod::find($slot->schedule_period_id);
        if (!$period) {
            $this->dispatch('error', ['message' => 'Schedule period not found.']);
            return;
        }

        // Store old appointment details for email
        $oldDate = $appointment->date;
        $oldTime = $appointment->time;

        // Update appointment
        $appointment->date = $this->rescheduleTargetDate;
        $appointment->time = Carbon::parse($slot->slot_start_time)->format('H:i');
        $appointment->schedule_id = $this->rescheduleSchedule->id;
        $appointment->slot_id = $this->rescheduleSelectedSlotId;
        $appointment->save();

        // Get patient and doctor information for email
        $patient = User::find($appointment->user_id);
        $doctor = User::find($appointment->doctor_id);

        // Send reschedule email to patient
        if ($patient && $patient->email) {
            $newDateFormatted = Carbon::parse($this->rescheduleTargetDate)->format('l, F j, Y');
            $newTimeFormatted = Carbon::parse($slot->slot_start_time)->format('g:i A');
            $oldDateFormatted = $oldDate ? Carbon::parse($oldDate)->format('l, F j, Y') : null;
            $oldTimeFormatted = $oldTime ? Carbon::parse($oldTime)->format('g:i A') : null;

            $emailData = [
                'patient_name' => $patient->full_name ?? $appointment->name ?? 'Patient',
                'doctor_name'  => $doctor->full_name ?? 'Doctor',
                'new_date'     => $newDateFormatted,
                'new_time'     => $newTimeFormatted,
                'old_date'     => $oldDateFormatted,
                'old_time'     => $oldTimeFormatted,
                'attend_type'  => $appointment->attend_type,
            ];

            try {
                Mail::send('emails.appointment-reschedule', $emailData, function ($message) use ($patient) {
                    $message->to($patient->email)
                        ->subject('Appointment Rescheduled - Doctor Appointment System');
                });
            } catch (\Exception $e) {
                // Log error but don't fail the reschedule operation
                \Log::error('Failed to send reschedule email: ' . $e->getMessage());
            }
        }

        // Reload appointment details
        $this->viewAppointmentDetails($this->reschedule_id);
        $this->resetPage();

        // Reset reschedule properties
        $this->reschedule_id = null;
        $this->rescheduleSelectedSlotId = null;
        $this->rescheduleTargetDate = null;
        $this->rescheduleSlots = [];
        $this->rescheduleSelectedDate = null;

        $this->dispatch('success', ['message' => 'Appointment rescheduled successfully.']);
        $this->dispatch('closeRescheduleModal');
    }

    protected function prepareRescheduleScheduleData(?int $doctorId = null): void
    {
        $this->rescheduleSchedule = Schedule::query()
            ->when($doctorId, fn($query) => $query->where('user_id', $doctorId))
            ->orderByDesc('created_at')
            ->first();

        if (!$this->rescheduleSchedule) {
            $this->rescheduleDatePickerConfig = $this->rescheduleFallbackConfig();
            return;
        }

        $this->rescheduleDatePickerConfig = $this->rescheduleBuildDatePickerConfig($this->rescheduleSchedule);
    }

    protected function rescheduleFallbackConfig(): array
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

    protected function rescheduleBuildDatePickerConfig(Schedule $schedule): array
    {
        $config = $this->rescheduleFallbackConfig();

        $config['disabledWeekdays'] = $this->rescheduleDecodeWeekdays($schedule->weekdays);

        $slotStats = $this->rescheduleGetSlotStatistics($schedule->id);
        $config['preSelectedDates'] = $this->rescheduleFetchPeriodDates($slotStats['fullyBooked']);

        $inactiveDates = $this->rescheduleFetchPeriodDates($slotStats['inactive']);
        [$singleDisabledDates, $disabledRanges] = $this->rescheduleSplitDatesIntoSinglesAndRanges($inactiveDates);

        $config['disabledDates'] = $singleDisabledDates;
        $config['disabledDateRanges'] = $disabledRanges;
        $config['initialSelectableDate'] = $this->rescheduleInitialSelectableDate;

        return $config;
    }

    protected function initializeRescheduleSelectedDate(): void
    {
        if (!$this->rescheduleSchedule) {
            $this->rescheduleSelectedDate = null;
            return;
        }

        $initialDate = $this->rescheduleDetermineInitialSelectableDate();

        $this->rescheduleInitialSelectableDate = $initialDate;

        if (!$initialDate) {
            $this->rescheduleSelectedDate = null;
            $this->rescheduleTargetDate = null;
            $this->rescheduleSlots = [];
            return;
        }

        $this->rescheduleSelectedDate = Carbon::parse($initialDate)->format('D d');
        $this->rescheduleTargetDate = Carbon::parse($initialDate)->toDateString();
        $this->rescheduleLoadSlotsForDate($initialDate);
    }

    protected function rescheduleDetermineInitialSelectableDate(): ?string
    {
        if (!$this->rescheduleSchedule) {
            return null;
        }

        $disabledWeekdays = $this->rescheduleDecodeWeekdays($this->rescheduleSchedule->weekdays);

        $periods = SchedulePeriod::where('schedule_id', $this->rescheduleSchedule->id)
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

    protected function rescheduleLoadSlotsForDate(string $date): void
    {
        $periodIds = SchedulePeriod::where('schedule_id', $this->rescheduleSchedule->id)
            ->whereDate('date', $date)
            ->pluck('id');

        if ($periodIds->isEmpty()) {
            $this->rescheduleSlots = [];
            return;
        }

        $this->rescheduleSlots = ScheduleSlot::whereIn('schedule_period_id', $periodIds)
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

    protected function rescheduleDecodeWeekdays(?string $weekdays): array
    {
        $decoded = json_decode($weekdays ?? '[]', true);

        if (!is_array($decoded)) {
            return [];
        }

        return array_values(array_filter($decoded, fn($value) => $value !== '' && $value !== null));
    }

    protected function rescheduleGetSlotStatistics(int $scheduleId): array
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

    protected function rescheduleFetchPeriodDates(array $periodIds): array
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

    protected function rescheduleSplitDatesIntoSinglesAndRanges(array $dates): array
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

    public $filterDateRange = [];
    public function render()
    {
        $clinicId = authAdminId();
        
        // Load doctors for filter dropdown
        $this->loadDoctors();
        
        // Reload selected doctor if it exists
        if ($this->selectedDoctorId && !$this->selectedDoctor) {
            $this->selectedDoctor = User::find($this->selectedDoctorId);
        }
        
        // Get clinic's doctor IDs based on filter
        if ($this->selectedDoctorId) {
            $clinicDoctorIds = [$this->selectedDoctorId];
        } else {
            $clinicDoctorIds = \App\Models\User::where('role', 'doctor')
                ->where('clinic_id', $clinicId)
                ->pluck('id')
                ->toArray();
        }

        $perPage = $this->sortingValue ?? 10;
        $now = Carbon::now();
        $dtExpr = DB::raw("STR_TO_DATE(CONCAT(`date`, ' ', `time`), '%Y-%m-%d %H:%i')");
        $status = $this->filter_status ?? 'pending';

        $appointmentsQuery = Appointment::query();
        
        // Filter by clinic's doctors
        if (!empty($clinicDoctorIds)) {
            $appointmentsQuery->whereIn('doctor_id', $clinicDoctorIds);
        } else {
            // If no doctors in clinic, return empty results
            $appointmentsQuery->whereRaw('1 = 0');
        }

        if ($status === 'active') {
            $appointmentsQuery
                ->where('status', 'approved')
                ->where($dtExpr, '>=', $now)
                ->orderBy($dtExpr, 'asc');
        } elseif ($status === 'cancelled') {
            $appointmentsQuery
                ->where('status', 'canceled')
                ->orderBy($dtExpr, 'desc');
        } elseif ($status === 'pending') {
            $appointmentsQuery
                ->where('status', 'pending')
                ->orderBy($dtExpr, 'asc');
        } elseif ($status === 'past') {
            $appointmentsQuery
                ->where(function ($q) use ($dtExpr, $now) {
                    $q->where('status', 'completed')
                        ->orWhere(function ($q2) use ($dtExpr, $now) {
                            $q2->where($dtExpr, '<', $now)
                                ->where('status', '!=', 'canceled');
                        });
                })
                ->orderBy($dtExpr, 'desc');
        } else {
            $appointmentsQuery->orderBy($dtExpr, 'desc');
        }

        if ($this->filterDateRange) {
            $appointmentsQuery->whereBetween('date', $this->filterDateRange);
        }

        $appointments = $appointmentsQuery->paginate($perPage);

        $this->dispatch('reload_scripts');
        return view('livewire.admin.appointments.appointment-component', [
            'appointments' => $appointments,
            'doctors' => $this->doctors,
            'selectedDoctor' => $this->selectedDoctor,
        ])->layout('livewire.admin.layouts.base');
    }
}
