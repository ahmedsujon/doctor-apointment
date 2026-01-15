<?php

namespace App\Livewire\Admin\Doctor;

use Carbon\Carbon;
use App\Models\User;
use Livewire\Component;
use App\Models\Schedule;
use App\Models\Department;
use App\Models\Designation;
use Illuminate\Support\Str;
use App\Models\ScheduleSlot;
use Livewire\WithFileUploads;
use App\Models\SchedulePeriod;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class CreateDoctorComponent extends Component
{
    use WithFileUploads;
    public $full_name, $email, $designation_id, $department_id, $phone, $password, $role = 'doctor', $icon, $uploadedIcon, $specialization, $blood_group, $date_of_birth, $address, $gender, $year_of_experience, $bio, $services_offered, $expertise, $education, $insurance_accepted, $availability;

    public $avatar, $cover, $uploadedAvatar, $uploadedCover;
    public $slot_duration = 30, $slot_gap = 5, $schedule_for = 1, $in_person = 1, $in_person_charge, $in_person_address, $virtual = 1, $virtual_charge, $virtual_address;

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

    public function getCompletionPercentageProperty()
    {
        $totalFields = 20; // Total number of important fields to track
        $filledFields = 0;

        // If no fields are filled, return 0
        $hasAnyData = !empty($this->full_name) || !empty($this->email) || !empty($this->designation_id) || 
                      !empty($this->department_id) || !empty($this->phone) || !empty($this->gender) ||
                      !empty($this->year_of_experience) || !empty($this->bio);
        
        if (!$hasAnyData) {
            return 0;
        }

        // General Info (4 fields)
        if (!empty($this->full_name)) {
            $filledFields++;
        }
        if (!empty($this->email)) {
            $filledFields++;
        }
        if (!empty($this->designation_id)) {
            $filledFields++;
        }
        if (!empty($this->department_id)) {
            $filledFields++;
        }

        // Personal Info (5 fields)
        if (!empty($this->phone)) {
            $filledFields++;
        }
        if (!empty($this->blood_group)) {
            $filledFields++;
        }
        if (!empty($this->date_of_birth)) {
            $filledFields++;
        }
        if (!empty($this->address)) {
            $filledFields++;
        }
        if (!empty($this->gender)) {
            $filledFields++;
        }

        // Professional Info (6 fields)
        if (!empty($this->year_of_experience)) {
            $filledFields++;
        }
        if (!empty($this->bio)) {
            $filledFields++;
        }
        if (!empty($this->services_offered)) {
            $filledFields++;
        }
        if (!empty($this->expertise)) {
            $filledFields++;
        }
        if (!empty($this->education)) {
            $filledFields++;
        }
        if (!empty($this->insurance_accepted)) {
            $filledFields++;
        }

        // Appointment Details (5 fields)
        // Check if at least one day is selected
        $hasSelectedDay = false;
        if ($this->availability) {
            foreach ($this->availability as $day => $details) {
                if (!empty($details['selected'])) {
                    $hasSelectedDay = true;
                    break;
                }
            }
        }
        if ($hasSelectedDay) {
            $filledFields++;
        }
        if (!empty($this->slot_duration)) {
            $filledFields++;
        }
        if (!empty($this->slot_gap)) {
            $filledFields++;
        }
        if (!empty($this->schedule_for)) {
            $filledFields++;
        }
        // Check if appointment types have charges when enabled
        $appointmentTypesConfigured = false;
        if ($this->in_person && !empty($this->in_person_charge)) {
            $appointmentTypesConfigured = true;
        } elseif ($this->virtual && !empty($this->virtual_charge)) {
            $appointmentTypesConfigured = true;
        }
        if ($appointmentTypesConfigured || (!$this->in_person && !$this->virtual)) {
            $filledFields++;
        }

        return min(100, round(($filledFields / $totalFields) * 100));
    }

    public function getGeneralInfoCompletedProperty()
    {
        return !empty($this->full_name) && !empty($this->email) && !empty($this->designation_id) && !empty($this->department_id);
    }

    public function getPersonalInfoCompletedProperty()
    {
        return !empty($this->phone) && !empty($this->gender) && !empty($this->address);
    }

    public function getProfessionalInfoCompletedProperty()
    {
        return !empty($this->year_of_experience) && !empty($this->bio);
    }

    public function getAppointmentDetailsCompletedProperty()
    {
        // Check if at least one day is selected
        $hasSelectedDay = false;
        if ($this->availability) {
            foreach ($this->availability as $day => $details) {
                if (!empty($details['selected'])) {
                    $hasSelectedDay = true;
                    break;
                }
            }
        }
        
        if (!$hasSelectedDay) {
            return false;
        }

        // Check if slot settings are configured
        if (empty($this->slot_duration) || empty($this->slot_gap) || empty($this->schedule_for)) {
            return false;
        }

        // Check if at least one appointment type is configured with charge
        if ($this->in_person && empty($this->in_person_charge)) {
            return false;
        }
        if ($this->virtual && empty($this->virtual_charge)) {
            return false;
        }

        return true;
    }

    public function getScheduleDateRangeProperty()
    {
        // Calculate date range based on schedule_for
        // Since this is for creating a new doctor, start from today
        $months = is_numeric($this->schedule_for) ? (int) $this->schedule_for : 1;
        if ($months < 1) {
            $months = 1;
        }
        
        $startDate = Carbon::now()->startOfDay();
        $endDate = $startDate->copy()->addMonths($months)->endOfMonth();
        
        return [
            'start' => $startDate->format('F d, Y'),
            'end' => $endDate->format('F d, Y'),
            'message' => "Schedule will be created from " . $startDate->format('F d, Y') . " to " . $endDate->format('F d, Y'),
        ];
    }

    public function updated($field)
    {
        $this->validateOnly($field, [
            'full_name'          => 'required|string|min:3|max:255',
            'email'              => 'required|email|unique:users,email',
            'phone'              => 'nullable|string|max:50|unique:users,phone',
            // 'password'           => 'required|string|min:6|max:100',
            'role'               => 'required|in:patient,doctor',

            'blood_group'        => 'nullable|string|max:10',
            'date_of_birth'      => 'nullable|date|before:today',
            'address'            => 'nullable|string|max:500',
            'gender'             => 'nullable|string',

            'year_of_experience' => 'nullable|string|max:50',
            'bio'                => 'nullable|string|max:50',
            'services_offered'   => 'nullable|string|max:50',
            'expertise'          => 'nullable|string|max:50',
            'education'          => 'nullable|string|max:50',
            'insurance_accepted' => 'nullable|string|max:50',
        ]);
    }

    public function storeDoctorData()
    {
        $this->validate([
            'full_name'          => 'required|string|min:3|max:255',
            'email'              => 'required|email|unique:users,email',
            'phone'              => 'nullable|string|max:50|unique:users,phone',
            // 'password'           => 'required|string|min:6|max:100',

            'blood_group'        => 'nullable|string',
            'date_of_birth'      => 'nullable|date|before:today',
            'address'            => 'nullable|string|max:500',
            'gender'             => 'nullable',

            'year_of_experience' => 'nullable|string',
            'bio'                => 'nullable|string',
            'services_offered'   => 'nullable|string|max:500',
            'expertise'          => 'nullable|string|max:500',
            'education'          => 'nullable',
            'insurance_accepted' => 'nullable',
        ]);

        // Generate random password
        $randomPassword = Str::random(8);

        $data = new User();
        $data->clinic_id = admin()->id;
        $data->designation_id = $this->designation_id;
        $data->department_id = $this->department_id;
        $data->full_name = $this->full_name;
        $data->email = $this->email;
        $data->phone = $this->phone ?? null;
        $data->role = $this->role;
        $data->password = Hash::make($randomPassword);

        $data->blood_group = $this->blood_group ?? null;
        $data->date_of_birth = $this->date_of_birth ?? null;
        $data->address = $this->address ?? null;
        $data->gender = $this->gender ?? null;

        $data->year_of_experience = $this->year_of_experience ?? null;
        $data->bio = $this->bio ?? null;
        $data->services_offered = $this->services_offered ?? null;
        $data->expertise = $this->expertise ?? null;
        $data->education = $this->education ?? null;
        $data->insurance_accepted = $this->insurance_accepted ?? null;

        if ($this->avatar) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->avatar->getClientOriginalExtension();
            $path = $this->avatar->storeAs('user-images', $fName, 'public_path');
            $data->avatar = 'uploads/' . $path;
        }

        if ($this->cover) {
            $fName = Str::uuid() . uniqid() . '_.' . $this->cover->getClientOriginalExtension();
            $path = $this->cover->storeAs('user-images', $fName, 'public_path');
            $data->cover = 'uploads/' . $path;
        }

        $data->save();
        $doctorId = $data->id;
        $doctorEmail = $data->email;
        $doctorName = $data->full_name;
        
        $this->generateSchedule($doctorId);

        // Prepare data for email
        $emailData = [
            'full_name' => $doctorName,
            'email' => $doctorEmail,
            'password' => $randomPassword,
        ];

        // Send email
        Mail::send('emails.user-registration-email', $emailData, function ($message) use ($emailData) {
            $message->to($emailData['email'])
                ->subject('Your Account Credentials for Doctor Appointment System');
        });

        $this->reset(['full_name', 'email']);

        session()->flash('success', 'Doctor added successfully!');
        return redirect()->route('admin.doctors');
        // $this->dispatch('success', ['message' => 'Doctor added successfully!']);
    }

    public function generateSchedule($doctorId)
    {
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
        $startDt = now()->startOfDay();
        $endDt = now()->copy()->addMonths($months)->endOfMonth()->endOfDay();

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
        $departments = Department::orderBy('name', 'ASC')->get();
        $designations = Designation::orderBy('id', 'ASC')->get();
        return view('livewire.admin.doctor.create-doctor-component', [
            'departments'  => $departments,
            'designations' => $designations,
        ])->layout('livewire.admin.layouts.base');
    }
}
